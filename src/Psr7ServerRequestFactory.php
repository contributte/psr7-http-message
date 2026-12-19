<?php declare(strict_types = 1);

namespace Contributte\Psr7;

use GuzzleHttp\Psr7\Utils;
use Nette\Http\IRequest;
use Nette\Http\RequestFactory;

class Psr7ServerRequestFactory
{

	public static function fromSuperGlobal(): Psr7ServerRequest
	{
		$psr7 = Psr7ServerRequest::fromGlobals();
		assert($psr7 instanceof Psr7ServerRequest);

		return $psr7;
	}

	public static function fromGlobal(): Psr7ServerRequest
	{
		$requestFactory = new RequestFactory();

		return self::fromNette($requestFactory->fromGlobals());
	}

	public static function fromNette(IRequest $request): Psr7ServerRequest
	{
		$psr7 = new Psr7ServerRequest(
			$request->getMethod(),
			Psr7UriFactory::fromNette($request->getUrl()),
			$request->getHeaders(),
			Utils::streamFor($request->getRawBody()),
			isset($_SERVER['SERVER_PROTOCOL']) && is_string($_SERVER['SERVER_PROTOCOL']) ? str_replace('HTTP/', '', $_SERVER['SERVER_PROTOCOL']) : '1.1',
			$_SERVER
		);

		$psr7 = $psr7->withCookieParams($request->getCookies())
			->withQueryParams($request->getQuery())
			->withParsedBody($request->getPost())
			->withUploadedFiles(Psr7ServerRequest::normalizeNetteFiles($request->getFiles()));

		// Nette-compatibility
		$psr7 = $psr7->withHttpRequest($request);

		return $psr7;
	}

}
