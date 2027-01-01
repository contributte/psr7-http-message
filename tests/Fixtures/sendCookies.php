<?php declare(strict_types = 1);

/**
 * Sends a response created from Nette response with cookies, used by HttpServer
 */

use Contributte\Psr7\Bridge\Psr7Response as ApplicationResponse;
use Contributte\Psr7\Psr7ResponseFactory;
use Nette\Application\Responses\TextResponse;
use Nette\Http\RequestFactory;
use Nette\Http\Response;

require_once __DIR__ . '/../../vendor/autoload.php';

$httpRequest = (new RequestFactory())->fromGlobals();
$httpResponse = new Response();
$httpResponse->addHeader('Set-Cookie', 'a=1');
$httpResponse->addHeader('Set-Cookie', 'b=1');

$response = Psr7ResponseFactory::fromNette($httpResponse)
	->withAddedHeader('Set-Cookie', 'c=1')
	->withAddedHeader('Set-Cookie', 'd=1');

// Presenter
$httpResponse->addHeader('Set-Cookie', 'presenter=1');

match ($httpRequest->getQuery('sender')) {
	'bridge' => (new ApplicationResponse($response))->send($httpRequest, $httpResponse),
	'nette' => $response->withApplicationResponse(new TextResponse(''))->send(),
};
