<?php declare(strict_types = 1);

namespace Contributte\Psr7;

use Contributte\Psr7\Extra\ExtraServerRequestTrait;
use Contributte\Psr7\Nette\NetteRequestTrait;
use GuzzleHttp\Psr7\LazyOpenStream;
use GuzzleHttp\Psr7\ServerRequest;
use InvalidArgumentException;
use Nette\Http\FileUpload;
use Override;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\UploadedFileInterface;

/**
 * @phpstan-type UploadedFiles array<array-key, UploadedFileInterface|UploadedFiles>
 * @phpstan-type NetteUploadedFiles array<array-key, Psr7UploadedFile|NetteUploadedFiles>
 * @method UploadedFiles getUploadedFiles()
 */
class Psr7ServerRequest extends ServerRequest
{

	use NetteRequestTrait;
	use ExtraServerRequestTrait;

	/**
	 * Converts Nette uploaded files to a PSR-7 uploaded files tree
	 *
	 * Keys and nesting of the form fields are preserved (e.g. ['avatar' => file, 'photos' => [file, file]]), as required by PSR-7.
	 *
	 * @param FileUpload[]|FileUpload[][]|mixed[]|mixed[][] $files
	 * @return NetteUploadedFiles
	 */
	public static function normalizeNetteFiles(array $files): array
	{
		$normalized = [];

		foreach ($files as $key => $file) {
			if ($file instanceof FileUpload) {
				$normalized[$key] = new Psr7UploadedFile(
					$file->getTemporaryFile(),
					$file->getSize(),
					$file->getError(),
					$file->getUntrustedName(),
					$file->getContentType()
				);
			} elseif (is_array($file)) {
				$normalized[$key] = self::normalizeNetteFiles($file);
			} elseif ($file === null) {
				continue;
			} else {
				throw new InvalidArgumentException('Invalid value in files specification');
			}
		}

		return $normalized;
	}

	public static function of(ServerRequestInterface $request): ServerRequestInterface
	{
		$new = new self(
			$request->getMethod(),
			$request->getUri(),
			$request->getHeaders(),
			$request->getBody(),
			$request->getProtocolVersion(),
			$request->getServerParams()
		);

		$new = $new->withAttributes($request->getAttributes())
			->withCookieParams($request->getCookieParams())
			->withUploadedFiles($request->getUploadedFiles())
			->withQueryParams($request->getQueryParams())
			->withParsedBody($request->getParsedBody());

		// Request target derived from URI is not pinned, so it follows later URI changes
		if ($request->getRequestTarget() !== $new->getRequestTarget()) {
			$new = $new->withRequestTarget($request->getRequestTarget());
		}

		return $new;
	}

	#[Override]
	public static function fromGlobals(): ServerRequestInterface
	{
		$method = isset($_SERVER['REQUEST_METHOD']) && is_string($_SERVER['REQUEST_METHOD']) ? $_SERVER['REQUEST_METHOD'] : 'GET';
		$headers = function_exists('getallheaders') ? getallheaders() : [];
		$uri = self::getUriFromGlobals();
		$body = new LazyOpenStream('php://input', 'r+');
		$protocol = isset($_SERVER['SERVER_PROTOCOL']) && is_string($_SERVER['SERVER_PROTOCOL']) ? str_replace('HTTP/', '', $_SERVER['SERVER_PROTOCOL']) : '1.1';

		$serverRequest = new self($method, $uri, $headers, $body, $protocol, $_SERVER);

		return $serverRequest
			->withCookieParams($_COOKIE)
			->withQueryParams($_GET)
			->withParsedBody($_POST)
			->withUploadedFiles(self::normalizeFiles($_FILES));
	}

	/**
	 * @param mixed[] $attributes
	 */
	public function withAttributes(array $attributes): static
	{
		$new = $this;
		foreach ($attributes as $key => $value) {
			$new = $new->withAttribute($key, $value);
		}

		return $new;
	}

}
