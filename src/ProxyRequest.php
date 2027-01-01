<?php declare(strict_types = 1);

namespace Contributte\Psr7;

use Contributte\Psr7\Extra\ExtraServerRequestTrait;
use Override;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamInterface;
use Psr\Http\Message\UploadedFileInterface;
use Psr\Http\Message\UriInterface;

/**
 * Tiny wrapper for PSR-7 ServerRequestInterface
 */
class ProxyRequest implements ServerRequestInterface
{

	use ExtraServerRequestTrait;

	public function __construct(
		protected ServerRequestInterface $inner,
	)
	{
	}

	public function getOriginalRequest(): ServerRequestInterface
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
	public function getRequestTarget(): string
	{
		return $this->inner->getRequestTarget();
	}

	#[Override]
	public function withRequestTarget(string $requestTarget): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withRequestTarget($requestTarget);

		return $new;
	}

	#[Override]
	public function getMethod(): string
	{
		return $this->inner->getMethod();
	}

	#[Override]
	public function withMethod(string $method): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withMethod($method);

		return $new;
	}

	#[Override]
	public function getUri(): UriInterface
	{
		return $this->inner->getUri();
	}

	#[Override]
	public function withUri(UriInterface $uri, bool $preserveHost = false): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withUri($uri, $preserveHost);

		return $new;
	}

	/**
	 * @return mixed[]
	 */
	#[Override]
	public function getServerParams(): array
	{
		return $this->inner->getServerParams();
	}

	/**
	 * @return mixed[]
	 */
	#[Override]
	public function getCookieParams(): array
	{
		return $this->inner->getCookieParams();
	}

	/**
	 * @param mixed[] $cookies
	 */
	#[Override]
	public function withCookieParams(array $cookies): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withCookieParams($cookies);

		return $new;
	}

	/**
	 * @return mixed[]
	 */
	#[Override]
	public function getQueryParams(): array
	{
		return $this->inner->getQueryParams();
	}

	/**
	 * @param mixed[] $query
	 */
	#[Override]
	public function withQueryParams(array $query): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withQueryParams($query);

		return $new;
	}

	/**
	 * @return array<array-key, UploadedFileInterface|mixed[]>
	 */
	#[Override]
	public function getUploadedFiles(): array
	{
		return $this->inner->getUploadedFiles();
	}

	/**
	 * @param UploadedFileInterface[]|mixed[] $uploadedFiles
	 */
	#[Override]
	public function withUploadedFiles(array $uploadedFiles): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withUploadedFiles($uploadedFiles);

		return $new;
	}

	/**
	 * @return mixed[]|object|null
	 */
	#[Override]
	public function getParsedBody(): array|object|null
	{
		return $this->inner->getParsedBody();
	}

	/**
	 * @param mixed[]|object|null $data
	 */
	#[Override]
	public function withParsedBody($data): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withParsedBody($data);

		return $new;
	}

	/**
	 * @return mixed[]
	 */
	#[Override]
	public function getAttributes(): array
	{
		return $this->inner->getAttributes();
	}

	#[Override]
	public function getAttribute(string $name, mixed $default = null): mixed
	{
		return $this->inner->getAttribute($name, $default);
	}

	#[Override]
	public function withAttribute(string $name, mixed $value): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withAttribute($name, $value);

		return $new;
	}

	#[Override]
	public function withoutAttribute(string $name): static
	{
		$new = clone $this;
		$new->inner = $this->inner->withoutAttribute($name);

		return $new;
	}

}
