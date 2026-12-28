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
		foreach ($this->getChangedHeaders() as $name => $values) {
			foreach ($values as $value) {
				// Cookies are added, setHeader() would remove those already set (e.g. by presenter)
				if (strcasecmp($name, 'Set-Cookie') === 0) {
					$this->httpResponse->addHeader($name, $value);
				} else {
					$this->httpResponse->setHeader($name, $value);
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
	 * @return string[][]
	 */
	private function getChangedHeaders(): array
	{
		$headers = [];

		foreach ($this->getHeaders() as $name => $values) {
			$initial = $this->initialHeaders[strtolower($name)] ?? [];

			if (strcasecmp($name, 'Set-Cookie') === 0) {
				// Cookies are independent of each other, those already set must not be sent again
				$values = array_values(array_diff($values, $initial));
			} elseif ($values === $initial) {
				continue;
			}

			$headers[$name] = $values;
		}

		return $headers;
	}

}
