<?php declare(strict_types = 1);

/**
 * Sends a response with the status, the reason phrase and the header from query, used by HttpServer
 */

use Contributte\Psr7\App\Micro;
use Contributte\Psr7\Bridge\Psr7Response as ApplicationResponse;
use Contributte\Psr7\Psr7Response;
use Nette\Application\Responses\TextResponse;
use Nette\Http\RequestFactory;
use Nette\Http\Response;

require_once __DIR__ . '/../../vendor/autoload.php';

$httpRequest = (new RequestFactory())->fromGlobals();
$response = (new Psr7Response())
	->withStatus((int) $httpRequest->getQuery('status'), $httpRequest->getQuery('reason') ?? '');

if ($httpRequest->getQuery('name') !== null) {
	$response = $response->withHeader($httpRequest->getQuery('name'), $httpRequest->getQuery('value'));
}

match ($httpRequest->getQuery('sender')) {
	'micro' => (new Micro())->send($response),
	'bridge' => (new ApplicationResponse($response))->send($httpRequest, new Response()),
	'nette' => $response->withHttpResponse(new Response())->withApplicationResponse(new TextResponse(''))->send(),
};
