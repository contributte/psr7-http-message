<?php declare(strict_types = 1);

/**
 * Changes Nette response after PSR-7 response was created from it, used by HttpServer
 */

use Contributte\Psr7\Psr7ResponseFactory;
use Nette\Application\Responses\TextResponse;
use Nette\Http\Response;

require_once __DIR__ . '/../../vendor/autoload.php';

$httpResponse = new Response();
$httpResponse->setContentType('text/html', 'utf-8');
$httpResponse->setHeader('X-Frame-Options', 'SAMEORIGIN');
$httpResponse->addHeader('Set-Cookie', 'a=1');
$httpResponse->addHeader('Set-Cookie', 'b=1');

if (isset($_GET['vary'])) { // @phpcs:ignore
	$httpResponse->setHeader('Vary', $_GET['vary']); // @phpcs:ignore
}

$response = Psr7ResponseFactory::fromNette($httpResponse);

// Presenter
if (isset($_GET['presenter'])) { // @phpcs:ignore
	$httpResponse->setCode(403, 'Access Denied');
	$httpResponse->setContentType('application/json');
	$httpResponse->addHeader('Set-Cookie', 'presenter=1');
	$httpResponse->addHeader('Vary', 'X-Requested-With');
	$httpResponse->addHeader('Link', '</presenter.css>; rel=preload');
}

if (($_GET['middleware'] ?? null) === 'attach another') { // @phpcs:ignore
	header_remove();
}

// Middleware
$response = match ($_GET['middleware'] ?? null) { // @phpcs:ignore
	null => $response,
	'status' => $response->withStatus(404),
	'initial status' => $response->withStatus(200),
	'location' => $response->withHeader('Location', '/login'),
	'replace' => $response->withHeader('content-type', 'text/plain')->withHeader('X-Frame-Options', 'DENY'),
	'initial header' => $response->withHeader('content-type', 'text/html; charset=utf-8'),
	'add' => $response->withHeader('X-Request-Id', '42')->withStatus(404)->withStatus(200),
	'remove' => $response->withoutHeader('X-Frame-Options')->withoutHeader('Set-Cookie'),
	'add vary' => $response->withAddedHeader('Vary', 'Origin')->withAddedHeader('Vary', 'Accept'),
	'replace vary' => $response->withHeader('vary', ['Origin', 'Accept']),
	'add link' => $response->withAddedHeader('Link', '</middleware.js>; rel=preload'),
	'multiple values' => $response->withHeader('X-Frame-Options', ['DENY', 'SAMEORIGIN']),
	'cookies' => $response->withAddedHeader('Set-Cookie', 'c=1')->withAddedHeader('Set-Cookie', 'd=1'),
	'replace cookies' => $response->withHeader('set-cookie', 'c=1'),
	'attach again' => $response->withHttpResponse($httpResponse)->withAddedHeader('Set-Cookie', 'c=1'),
	'attach another' => $response->withHttpResponse(new Response()),
	'attach later' => Psr7ResponseFactory::fromGlobal()->withHeader('Set-Cookie', 'c=1')->withHttpResponse($httpResponse),
};

$response->withApplicationResponse(new TextResponse(''))->send();
