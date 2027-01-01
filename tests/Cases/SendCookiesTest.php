<?php declare(strict_types = 1);

namespace Tests\Cases;

use Tester\Assert;
use Tester\TestCase;
use Tests\Fixtures\HttpServer;

require_once __DIR__ . '/../bootstrap.php';

class SendCookiesTest extends TestCase
{

	/**
	 * Cookie copied from the Nette response is sent only once
	 *
	 * @dataProvider provideSenders
	 */
	public function testCookies(string $sender): void
	{
		$headers = HttpServer::fetchHeaders(__DIR__ . '/../Fixtures/sendCookies.php', ['sender' => $sender]);
		$cookies = array_values(array_filter($headers, static fn (string $header): bool => stripos($header, 'Set-Cookie:') === 0));

		Assert::same(['Set-Cookie: a=1', 'Set-Cookie: b=1', 'Set-Cookie: presenter=1', 'Set-Cookie: c=1', 'Set-Cookie: d=1'], $cookies);
	}

	/**
	 * @return list<array{string}>
	 */
	public function provideSenders(): array
	{
		return [['bridge'], ['nette']];
	}

}

(new SendCookiesTest())->run();
