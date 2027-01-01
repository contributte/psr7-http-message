<?php declare(strict_types = 1);

namespace Contributte\Psr7\Extra;

use Contributte\Psr7\Psr7Stream;
use JsonSerializable;
use Nette\Utils\Json;

/**
 * @method Psr7Stream getBody()
 */
trait ExtraResponseTrait
{

	public function appendBody(string $body): static
	{
		$this->getBody()->write($body);

		return $this;
	}

	public function rewindBody(): static
	{
		$this->getBody()->rewind();

		return $this;
	}

	public function writeBody(string $body): static
	{
		$this->getBody()->write($body);

		return $this;
	}

	/**
	 * @param mixed[] $data
	 */
	public function writeJsonBody(array $data): static
	{
		return $this
			->writeBody(Json::encode($data))
			->withHeader('Content-Type', 'application/json');
	}

	public function writeJsonObject(JsonSerializable $object): static
	{
		return $this
			->writeBody(Json::encode($object))
			->withHeader('Content-Type', 'application/json');
	}

	public function getJsonBody(bool $assoc = true): mixed
	{
		return Json::decode($this->getContents(), forceArrays: $assoc);
	}

	/**
	 * Read body from the beginning (or from the current position), non-seekable stream is always read from its current position
	 */
	public function getContents(bool $rewind = true): string
	{
		if ($rewind && $this->getBody()->isSeekable()) {
			$this->rewindBody();
		}

		return $this->getBody()->getContents();
	}

	/**
	 * @param string[]|string[][] $headers
	 */
	public function withHeaders(array $headers): static
	{
		$new = clone $this;
		foreach ($headers as $key => $value) {
			$new = $new->withHeader($key, $value);
		}

		return $new;
	}

	public function withRedirect(string $url, int $statusCode = 302): static
	{
		return $this
			->withStatus($statusCode)
			->withHeader('Location', $url);
	}

}
