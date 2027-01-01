# Contributte PSR-7

`PSR-7` is HTTP message interface. It's very useful interface especially for middleware / relay pattern. Read more on official [PHP-FIG](http://www.php-fig.org/psr/psr-7/) website.

This package is based on great [guzzle/psr7](https://github.com/guzzle/psr7) implementation. Only adds some extra features for convenient usage in [`Nette Framework`](https://github.com/nette).

## Content

- [Setup](#setup)
- [Psr7Request](#psr7request)
- [Psr7ServerRequest](#psr7serverrequest)
- [Psr7Response](#psr7response)
- [Bridge](#bridge)

## Setup

```bash
composer require contributte/psr7-http-message
```

Factories and Nette integration require `nette/http` (and `nette/application` for application request and response).

## `Psr7Request`

The easiest way is to create request using `Psr7RequestFactory`.

```php
use Contributte\Psr7\Psr7RequestFactory;

$psr7 = Psr7RequestFactory::fromGlobal();
```

In Nette application we can use existing `Nette\Http\Request`.

```php
use Contributte\Psr7\Psr7RequestFactory;
use Nette\Http\RequestFactory;

$httpRequest = (new RequestFactory())->fromGlobals();
$psr7 = Psr7RequestFactory::fromNette($httpRequest);
```

You can fill `Nette\Http\IRequest` and `Nette\Application\Request` over methods:

```php
use Contributte\Psr7\Psr7RequestFactory;

$psr7 = Psr7RequestFactory::fromGlobal();
$psr7 = $psr7->withHttpRequest($httpRequest);
$psr7 = $psr7->withApplicationRequest($applicationRequest);
```

Additional methods (against PSR7 interface):
- of(RequestInterface $request): self
- getContents(): string
- getContentsCopy(): string - reads the whole body and rewinds the stream (non-seekable stream is consumed)
- getJsonBody(bool $assoc = true): mixed
- getJsonBodyCopy(bool $assoc = true): mixed - reads the whole body and rewinds the stream (non-seekable stream is consumed)
- withNewUri(string $uri): self - returns clone with given url
- getHttpRequest(): Nette\Http\IRequest
- withHttpRequest(Nette\Http\IRequest $request): self
- getApplicationRequest(): Nette\Application\Request
- withApplicationRequest(Nette\Application\Request $request): self

## `Psr7ServerRequest`

Create server request using `Psr7ServerRequestFactory`.

```php
use Contributte\Psr7\Psr7ServerRequestFactory;

$psr7 = Psr7ServerRequestFactory::fromSuperGlobal(); // from $_SERVER, $_GET, ...
$psr7 = Psr7ServerRequestFactory::fromGlobal(); // using Nette\Http\RequestFactory
$psr7 = Psr7ServerRequestFactory::fromNette($httpRequest);
```

Additional methods (against PSR7 interface):
- normalizeNetteFiles(array $files): array - converts a tree of `Nette\Http\FileUpload` to a tree of `Psr7UploadedFile`
- of(ServerRequestInterface $request): self
- fromGlobals(): self
- withAttributes(array $attributes): self
- hasQueryParam(string $name): bool
- getQueryParam(string $name, mixed $default = null): mixed

Uploaded files keep names and nesting of the form fields, as required by PSR-7. Until version 0.11 they were a flat list, so use names instead of indexes.

```php
$avatar = $psr7->getUploadedFiles()['avatar']; // <input type="file" name="avatar">
$photos = $psr7->getUploadedFiles()['photos']; // <input type="file" name="photos[]" multiple>, array of files
```

## `Psr7Response`

The easiest way is to create request using `Psr7ResponseFactory`.

```php
use Contributte\Psr7\Psr7ResponseFactory;

$psr7 = Psr7ResponseFactory::fromGlobal();
```

In Nette application we can use existing `Nette\Http\Response`.

```php
use Contributte\Psr7\Psr7ResponseFactory;

$httpResponse = new Nette\Http\Response();
$psr7 = Psr7ResponseFactory::fromNette($httpResponse);
```

You can fill `Nette\Http\IResponse` and `Nette\Application\Response` over methods:

```php
use Contributte\Psr7\Psr7ResponseFactory;

$psr7 = Psr7ResponseFactory::fromGlobal();
$psr7 = $psr7->withHttpResponse($httpResponse);
$psr7 = $psr7->withApplicationResponse($applicationResponse);
```

Additional methods (against PSR7 interface):
- of(ResponseInterface $response): self
- fromGlobals(): self
- appendBody(string $body): self
- rewindBody(): self
- writeBody(string $body): self
- writeJsonBody(array $data): self
- writeJsonObject(JsonSerializable $object): self
- getJsonBody(bool $assoc = true): mixed
- getContents(bool $rewind = true): string
- withHeaders(array $headers): self
- withRedirect(string $url, int $statusCode = 302): self
- getHttpResponse(): ?Nette\Http\IResponse
- withHttpResponse(Nette\Http\IResponse $response): self
- hasHttpResponse(): bool
- getApplicationResponse(): ?Nette\Application\Response
- withApplicationResponse(Nette\Application\Response $response): self
- hasApplicationResponse(): bool
- send(): void
- sendHeaders(): void
- sendBody(): void

## Bridge

### `Psr7Response`

Nette Application response that wraps a PSR-7 `ResponseInterface`. Allows sending PSR-7 responses directly from Nette presenters.

```php
use Contributte\Psr7\Bridge\Psr7Response;

$this->sendResponse(new Psr7Response($psr7));
```

## API

**MessageInterface**

- `getProtocolVersion: string`
- `withProtocolVersion(string $version): static`
- `getHeaders(): array`
- `hasHeader(string $name): bool`
- `getHeader(string $name): string[]`
- `getHeaderLine(string $name): string`
- `withHeader(string $name, string|string[] $value): static`
- `withAddedHeader(string $name, string|string[] $value): static`
- `withoutHeader(string $name): static`
- `getBody(): StreamInterface`
- `withBody(StreamInterface $body): static`

**RequestInterface** << **MessageInterface**

- `getRequestTarget(): string`
- `withRequestTarget($requestTarget): static`
- `getMethod(): string`
- `withMethod(string $method): static`
- `getUri(): UriInterface`
- `withUri(UriInterface $uri, bool $preserveHost = false): static`

**ServerRequestInterface** << **RequestInterface**

- `getServerParams(): array`
- `getCookieParams(): array`
- `withCookieParams(array $cookies): static`
- `getQueryParams(): array`
- `withQueryParams(array $query): static`
- `getUploadedFiles(): array` - tree of `UploadedFileInterface`
- `withUploadedFiles(array $uploadedFiles): static`
- `getParsedBody(): mixed`
- `withParsedBody($data): static`
- `getAttributes(): mixed[]`
- `getAttribute(string $name, $default = null): mixed`
- `withAttribute(string $name, $value): static`
- `withoutAttribute(string $name): static`

**ResponseInterface** << **MessageInterface**

- `getStatusCode(): int`
- `withStatus(int $code, string $reasonPhrase = ''): static`
- `getReasonPhrase(): string`

**StreamInterface**

- `__toString(): string`
- `close(): void`
- `detach(): ?resource`
- `getSize(): ?int`
- `tell(): int`
- `eof(): bool`
- `isSeekable(): bool`
- `seek(int $offset, int $whence = SEEK_SET): void`
- `rewind(): void`
- `isWritable(): bool`
- `write($string): void`
- `isReadable(): bool`
- `read($length): string`
- `getContents(): string`
- `getMetadata(?string $key = null): mixed`

**UriInterface**

- `getScheme(): string`
- `withScheme(string $scheme): static`
- `getAuthority(): string`
- `getUserInfo(): string`
- `withUserInfo(string $user, ?string $password = null): static`
- `getHost(): string`
- `withHost(string $host): static`
- `getPort(): ?int`
- `withPort(?int $port): static`
- `getPath(): string`
- `withPath(string $path): static`
- `getQuery(): string`
- `withQuery(string $query): static`
- `getFragment(): string`
- `withFragment(string $fragment): static`
- `__toString(): string`

**UploadedFileInterface**

- `getStream(): StreamInterface`
- `moveTo($targetPath): void`
- `getSize(): ?int`
- `getError(): int`
- `getClientFilename(): ?string`
- `getClientMediaType(): ?string`
