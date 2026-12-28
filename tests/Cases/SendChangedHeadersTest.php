<?php declare(strict_types = 1);

namespace Tests\Cases;

use Contributte\Psr7\Psr7Response;
use Tester\Assert;
use Tester\TestCase;
use Tests\Fixtures\RecordingResponse;

require_once __DIR__ . '/../bootstrap.php';

class SendChangedHeadersTest extends TestCase
{

	public function testOnlyChangesAreSent(): void
	{
		$nette = new RecordingResponse(200, ['X-Frame-Options' => 'SAMEORIGIN', 'Set-Cookie' => 'a=1']);
		$response = (new Psr7Response(200, $nette->getHeaders()))
			->withHttpResponse($nette)
			->withStatus(404, 'User not found')
			->withHeader('X-Request-Id', '42')
			->withAddedHeader('Set-Cookie', 'b=2');

		$response->sendHeaders();

		// Status is sent after headers
		Assert::same(['add Set-Cookie: b=2', 'set X-Request-Id: 42', 'code 404 User not found'], $nette->calls);
	}

	public function testUnchangedStatusOfNetteResponseIsKept(): void
	{
		$nette = new RecordingResponse(200, ['X-Frame-Options' => 'SAMEORIGIN']);
		$response = (new Psr7Response(200, $nette->getHeaders()))->withHttpResponse($nette);
		$nette->setCode(403);
		$nette->calls = [];

		$response->sendHeaders();

		Assert::same(403, $nette->getCode());
		Assert::notContains('code 200', $nette->calls);
		Assert::notContains('set X-Frame-Options: SAMEORIGIN', $nette->calls);
	}

	public function testSameNetteResponseAttachedAgain(): void
	{
		$nette = new RecordingResponse(200);
		$response = (new Psr7Response())->withHttpResponse($nette)->withStatus(201);
		$attached = $response->withHttpResponse($nette);

		Assert::notSame($response, $attached);
		Assert::same($nette, $attached->getHttpResponse());

		// Change made before is still recognized
		$attached->sendHeaders();
		Assert::same(['code 201 Created'], $nette->calls);
	}

}

(new SendChangedHeadersTest())->run();
