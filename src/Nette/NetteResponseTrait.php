<?php declare(strict_types = 1);

namespace Contributte\Psr7\Nette;

use Contributte\Psr7\Exception\Logical\InvalidStateException;
use Nette\Application\Application;
use Nette\Application\Response as ApplicationResponse;
use Nette\Http\IResponse as HttpResponse;
use Nette\Http\RequestFactory;
use Nette\Http\Response;

trait NetteResponseTrait
{

	/**
	 * Headers whose values are independent of each other, so they are added to those set in the Nette response
	 */
	private const array LIST_HEADERS = ['link', 'set-cookie', 'vary'];

	protected ?HttpResponse $httpResponse = null;

	protected ?ApplicationResponse $applicationResponse = null;

	/**
	 * Status code of the Nette response at the time it was attached
	 */
	private ?int $initialCode = null;

	/**
	 * Headers (with lowercase names) of the Nette response at the time it was attached
	 *
	 * @var array<string, string[]>
	 */
	private array $initialHeaders = [];

	public function getHttpResponse(): ?HttpResponse
	{
		return $this->httpResponse;
	}

	public function withHttpResponse(HttpResponse $response): static
	{
		$new = clone $this;
		$new->httpResponse = $response;

		if ($response === $this->httpResponse) {
			return $new;
		}

		$new->initialCode = $response->getCode();
		$new->initialHeaders = array_map(
			static fn (string|array $value): array => (array) $value,
			array_change_key_case($response->getHeaders())
		);

		return $new;
	}

	public function hasHttpResponse(): bool
	{
		return $this->httpResponse !== null;
	}

	public function getApplicationResponse(): ?ApplicationResponse
	{
		return $this->applicationResponse;
	}

	public function withApplicationResponse(ApplicationResponse $response): static
	{
		$new = clone $this;
		$new->applicationResponse = $response;

		return $new;
	}

	public function hasApplicationResponse(): bool
	{
		return $this->applicationResponse !== null;
	}

	/**
	 * FINALIZE ****************************************************************
	 */

	/**
	 * Send whole response
	 */
	public function send(): void
	{
		$this->sendHeaders();
		$this->sendBody();
	}

	/**
	 * Send status code and headers which differ from those the Nette response had when it was attached,
	 * the others may have been changed in the Nette response since then (e.g. by presenter)
	 */
	public function sendHeaders(): void
	{
		if ($this->httpResponse === null) {
			throw new InvalidStateException(sprintf('Cannot send response without %s', Response::class));
		}

		// Send headers
		foreach ($this->getHeaders() as $name => $values) {
			$initial = $this->initialHeaders[strtolower($name)] ?? [];

			if ($values === $initial) {
				continue;
			}

			// setHeader() would remove values already set (e.g. by presenter)
			$replace = !$this->isHeaderExtended($name, $values, $initial);

			foreach ($replace ? $values : array_diff($values, $initial) as $value) {
				if ($replace) {
					$this->httpResponse->setHeader($name, $value);
					$replace = false;
				} else {
					$this->httpResponse->addHeader($name, $value);
				}
			}
		}

		// Send status code after headers, PHP changes it when some of them are sent (e.g. Location or WWW-Authenticate)
		$code = $this->getStatusCode();

		if ($code !== $this->initialCode) {
			$reason = $this->getReasonPhrase();
			$this->httpResponse->setCode($code, $reason !== '' ? $reason : null);
		} elseif (http_response_code() !== $this->httpResponse->getCode()) {
			$this->httpResponse->setCode($this->httpResponse->getCode());
		}
	}

	/**
	 * Send body
	 */
	public function sendBody(): void
	{
		if ($this->httpResponse === null) {
			throw new InvalidStateException(sprintf('Cannot send response without %s', Response::class));
		}

		if ($this->applicationResponse === null) {
			throw new InvalidStateException(sprintf('Cannot send response without %s', Application::class));
		}

		$this->applicationResponse->send((new RequestFactory())->fromGlobals(), $this->httpResponse);
	}

	/**
	 * Are the values only added to the initial ones? Cookies are always added.
	 *
	 * @param string[] $values
	 * @param string[] $initial
	 */
	private function isHeaderExtended(string $name, array $values, array $initial): bool
	{
		$name = strtolower($name);

		return $name === 'set-cookie' || (in_array($name, self::LIST_HEADERS, true) && array_diff($initial, $values) === []);
	}

}
