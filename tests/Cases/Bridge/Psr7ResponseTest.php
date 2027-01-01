<?php declare(strict_types = 1);

namespace Tests\Cases\Bridge;

use Contributte\Psr7\Bridge\Psr7Response;
use Contributte\Psr7\Psr7Response as Psr7MessageResponse;
use Contributte\Tester\Utils\Httpkit;
use GuzzleHttp\Psr7\PumpStream;
use Nette\Http\Request;
use Nette\Http\Response;
use Nette\Http\UrlScript;
use Psr\Http\Message\ResponseInterface;
use Tester\Assert;
use Tester\TestCase;
use Tests\Fixtures\RecordingHttpResponse;

require_once __DIR__ . '/../../bootstrap.php';

class Psr7ResponseTest extends TestCase
{

	public function testGetResponse(): void
	{
		$psr7Response = Psr7MessageResponse::fromGlobals();
		$response = new Psr7Response($psr7Response);

		Assert::type(ResponseInterface::class, $response->getResponse());
		Assert::same($psr7Response, $response->getResponse());
	}

	public function testSend(): void
	{
		$psr7Response = Psr7MessageResponse::fromGlobals()
			->withStatus(201)
			->withHeader('X-Custom', 'test-value')
			->withHeader('Content-Type', 'application/json');

		$psr7Response->getBody()->write('{"foo":"bar"}');

		$response = new Psr7Response($psr7Response);

		$httpRequest = new Request(new UrlScript('https://example.com'));
		$httpResponse = new Response();

		Httpkit::wrap(function () use ($response, $httpRequest, $httpResponse): void {
			ob_start();
			$response->send($httpRequest, $httpResponse);
			$output = ob_get_clean();

			Assert::equal('{"foo":"bar"}', $output);
		});

		Assert::equal(201, $httpResponse->getCode());
	}

	public function testSendWithEmptyBody(): void
	{
		$psr7Response = Psr7MessageResponse::fromGlobals()
			->withStatus(204);

		$response = new Psr7Response($psr7Response);

		$httpRequest = new Request(new UrlScript('https://example.com'));
		$httpResponse = new Response();

		Httpkit::wrap(function () use ($response, $httpRequest, $httpResponse): void {
			ob_start();
			$response->send($httpRequest, $httpResponse);
			$output = ob_get_clean();

			Assert::equal('', $output);
		});

		Assert::equal(204, $httpResponse->getCode());
	}

	public function testSendWithMultipleHeaders(): void
	{
		$psr7Response = Psr7MessageResponse::fromGlobals()
			->withStatus(200)
			->withHeader('X-First', 'first')
			->withHeader('X-Second', 'second');

		$psr7Response->getBody()->write('content');

		$response = new Psr7Response($psr7Response);

		$httpRequest = new Request(new UrlScript('https://example.com'));
		$httpResponse = new Response();

		Httpkit::wrap(function () use ($response, $httpRequest, $httpResponse): void {
			ob_start();
			$response->send($httpRequest, $httpResponse);
			ob_end_clean();
		});

		Assert::equal(200, $httpResponse->getCode());
	}

	public function testSendHeaderWithMultipleValues(): void
	{
		$psr7Response = Psr7MessageResponse::fromGlobals()
			->withHeader('X-Single', 'one')
			->withAddedHeader('Link', '</a.css>; rel=preload')
			->withAddedHeader('Link', '</b.js>; rel=preload')
			->withAddedHeader('Set-Cookie', 'a=1')
			->withAddedHeader('Set-Cookie', 'b=2');

		$httpResponse = new RecordingHttpResponse();

		Httpkit::wrap(fn () => (new Psr7Response($psr7Response))->send(new Request(new UrlScript('https://example.com')), $httpResponse));

		Assert::same([
			['set', 'X-Single', 'one'],
			['set', 'Link', '</a.css>; rel=preload'],
			['add', 'Link', '</b.js>; rel=preload'],
			['add', 'Set-Cookie', 'a=1'],
			['add', 'Set-Cookie', 'b=2'],
		], $httpResponse->calls);
	}

	public function testSendHeaderEdgeValues(): void
	{
		$httpResponse = new RecordingHttpResponse();
		$psr7Response = Psr7MessageResponse::fromGlobals()
			->withHeader('set-cookie', ['a=1', 'a=1'])
			->withHeader('X-Empty', '')
			->withHeader('X-Same', ['a', 'a']);

		Httpkit::wrap(fn () => (new Psr7Response($psr7Response))->send(new Request(new UrlScript('https://example.com')), $httpResponse));

		// Name of cookie header is case-insensitive, empty and repeated values are sent too
		Assert::same([
			['add', 'set-cookie', 'a=1'],
			['add', 'set-cookie', 'a=1'],
			['set', 'X-Empty', ''],
			['set', 'X-Same', 'a'],
			['add', 'X-Same', 'a'],
		], $httpResponse->calls);
	}

	public function testSendNonSeekableBody(): void
	{
		$psr7Response = Psr7MessageResponse::fromGlobals()->withBody(new PumpStream(function (): string|false {
			static $chunks = ['foo', 'bar'];

			return array_shift($chunks) ?? false;
		}));

		$response = new Psr7Response($psr7Response);

		Httpkit::wrap(function () use ($response): void {
			ob_start();
			$response->send(new Request(new UrlScript('https://example.com')), new Response());
			Assert::same('foobar', ob_get_clean());
		});
	}

}

(new Psr7ResponseTest())->run();
