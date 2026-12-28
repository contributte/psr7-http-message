<?php declare(strict_types = 1);

namespace Tests\Cases;

use Tester\Assert;
use Tester\TestCase;
use Tests\Fixtures\HttpServer;

require_once __DIR__ . '/../bootstrap.php';

class SendStatusTest extends TestCase
{

	/**
	 * @dataProvider provideResponses
	 */
	public function testStatusIsNotChangedByHeader(string $sender, int $status, string $reason, string $name, string $value): void
	{
		$headers = HttpServer::fetchHeaders(__DIR__ . '/../Fixtures/send.php', [
			'sender' => $sender,
			'status' => $status,
			'name' => $name,
			'value' => $value,
		]);

		Assert::match('HTTP/1.%d% ' . $status . ' ' . $reason, $headers[0]);
		Assert::contains($name . ': ' . $value, $headers);
	}

	/**
	 * @return iterable<array{string, int, string, string, string}>
	 */
	public function provideResponses(): iterable
	{
		foreach (['micro', 'bridge', 'nette'] as $sender) {
			yield [$sender, 200, 'OK', 'Location', '/users/1'];
			yield [$sender, 201, 'Created', 'Location', '/users/1'];
			yield [$sender, 202, 'Accepted', 'Location', '/jobs/1'];
			yield [$sender, 302, 'Found', 'Location', '/login'];
			yield [$sender, 404, 'Not Found', 'Location', '/users'];
			yield [$sender, 401, 'Unauthorized', 'WWW-Authenticate', 'Bearer'];
			yield [$sender, 403, 'Forbidden', 'WWW-Authenticate', 'Bearer error="insufficient_scope"'];
		}
	}

	/**
	 * @dataProvider provideSenders
	 */
	public function testStatusWithoutHeader(string $sender): void
	{
		$headers = HttpServer::fetchHeaders(__DIR__ . '/../Fixtures/send.php', ['sender' => $sender, 'status' => 404]);

		Assert::match('HTTP/1.%d% 404 Not Found', $headers[0]);
	}

	/**
	 * @dataProvider provideSenders
	 */
	public function testReasonPhrase(string $sender): void
	{
		$headers = HttpServer::fetchHeaders(__DIR__ . '/../Fixtures/send.php', [
			'sender' => $sender,
			'status' => 404,
			'reason' => 'User Not Found',
			'name' => 'Location',
			'value' => '/users',
		]);

		Assert::match('HTTP/1.%d% 404 User Not Found', $headers[0]);
	}

	/**
	 * @return iterable<array{string}>
	 */
	public function provideSenders(): iterable
	{
		yield ['micro'];
		yield ['bridge'];
		yield ['nette'];
	}

}

(new SendStatusTest())->run();
