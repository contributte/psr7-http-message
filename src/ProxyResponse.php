<?php declare(strict_types = 1);

namespace Contributte\Psr7;

use Contributte\Psr7\Extra\ExtraResponseTrait;
use Override;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

/**
 * Tiny wrapper for PSR-7 ResponseInterface
 */
class ProxyResponse implements ResponseInterface
{

	use ExtraResponseTrait;

	public function __construct(
		protected ResponseInterface $inner,
	)
	{
	}

	public function getOriginalResponse(): ResponseInterface
	{
		return $this->inner;
	}

	#[Override]
	public function getProtocolVersion(): string
	{
		return $this->inner->getProtocolVersion();
	}

	#[Override]
	public function withProtocolVersion(string $version): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withProtocolVersion($version);

		return $new;
	}

	/**
	 * @return string[][]
	 */
	#[Override]
	public function getHeaders(): array
	{
		return $this->inner->getHeaders();
	}

	#[Override]
	public function hasHeader(string $name): bool
	{
		return $this->inner->hasHeader($name);
	}

	/**
	 * @return string[]
	 */
	#[Override]
	public function getHeader(string $name): array
	{
		return $this->inner->getHeader($name);
	}

	#[Override]
	public function getHeaderLine(string $name): string
	{
		return $this->inner->getHeaderLine($name);
	}

	/**
	 * @param string|string[] $value
	 */
	#[Override]
	public function withHeader(string $name, $value): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withHeader($name, $value);

		return $new;
	}

	/**
	 * @param string|string[] $value
	 */
	#[Override]
	public function withAddedHeader(string $name, $value): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withAddedHeader($name, $value);

		return $new;
	}

	#[Override]
	public function withoutHeader(string $name): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withoutHeader($name);

		return $new;
	}

	#[Override]
	public function getBody(): StreamInterface
	{
		return $this->inner->getBody();
	}

	#[Override]
	public function withBody(StreamInterface $body): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withBody($body);

		return $new;
	}

	#[Override]
	public function getStatusCode(): int
	{
		return $this->inner->getStatusCode();
	}

	#[Override]
	public function withStatus(int $code, string $reasonPhrase = ''): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withStatus($code, $reasonPhrase);

		return $new;
	}

	#[Override]
	public function getReasonPhrase(): string
	{
		return $this->inner->getReasonPhrase();
	}

}
