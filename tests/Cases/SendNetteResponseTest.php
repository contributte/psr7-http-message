<?php declare(strict_types = 1);

namespace Tests\Cases;

use Tester\Assert;
use Tester\TestCase;
use Tests\Fixtures\HttpServer;

require_once __DIR__ . '/../bootstrap.php';

class SendNetteResponseTest extends TestCase
{

	private const string HTML = 'text/html; charset=utf-8';

	private const string JSON = 'application/json';

	/**
	 * @param list<string> $cookies
	 * @dataProvider provideResponses
	 */
	public function testSend(
		bool $presenter,
		?string $middleware,
		string $status,
		string $contentType,
		string $frameOptions,
		array $cookies,
	): void
	{
		$headers = self::fetchHeaders($presenter, $middleware);

		Assert::match('HTTP/1.%d% ' . $status, $headers[0]);
		Assert::same([$contentType], self::filter($headers, 'Content-Type'));
		Assert::same([$frameOptions], self::filter($headers, 'X-Frame-Options'));
		Assert::same($cookies, self::filter($headers, 'Set-Cookie'));
	}

	/**
	 * @return array<string, array{bool, string|null, string, string, string, list<string>}>
	 */
	public function provideResponses(): array
	{
		$initial = ['a=1', 'b=1'];
		$changed = ['a=1', 'b=1', 'presenter=1'];

		return [
			'nothing is changed' => [false, null, '200 OK', self::HTML, 'SAMEORIGIN', $initial],
			'presenter' => [true, null, '403 Access Denied', self::JSON, 'SAMEORIGIN', $changed],
			'status by middleware' => [false, 'status', '404 Not Found', self::HTML, 'SAMEORIGIN', $initial],
			'status by presenter and middleware' => [true, 'status', '404 Not Found', self::JSON, 'SAMEORIGIN', $changed],
			'redirect header does not change status' => [false, 'location', '200 OK', self::HTML, 'SAMEORIGIN', $initial],
			'redirect header does not change status by presenter' => [true, 'location', '403 %a%', self::JSON, 'SAMEORIGIN', $changed],
			'replaced headers' => [true, 'replace', '403 Access Denied', 'text/plain;charset=UTF-8', 'DENY', $changed],
			'added header' => [true, 'add', '403 Access Denied', self::JSON, 'SAMEORIGIN', $changed],
			'removed headers are kept' => [true, 'remove', '403 Access Denied', self::JSON, 'SAMEORIGIN', $changed],
			'cookies from all sources' => [true, 'cookies', '403 Access Denied', self::JSON, 'SAMEORIGIN', [...$changed, 'c=1', 'd=1']],
			'cookies without presenter' => [false, 'cookies', '200 OK', self::HTML, 'SAMEORIGIN', [...$initial, 'c=1', 'd=1']],
			'cookies are not replaced' => [true, 'replace cookies', '403 Access Denied', self::JSON, 'SAMEORIGIN', [...$changed, 'c=1']],
			'same Nette response attached again' => [true, 'attach again', '403 Access Denied', self::JSON, 'SAMEORIGIN', [...$changed, 'c=1']],
			// Nette knows only the last one of headers with the same name
			'another Nette response' => [true, 'attach another', '200 OK', self::HTML, 'SAMEORIGIN', ['b=1']],
			'Nette response attached after presenter' => [true, 'attach later', '200 OK', self::JSON, 'SAMEORIGIN', [...$changed, 'c=1']],
			// Documented limit, values set to the original ones are not recognized as changes
			'original status set by middleware' => [true, 'initial status', '403 Access Denied', self::JSON, 'SAMEORIGIN', $changed],
			'original header set by middleware' => [true, 'initial header', '403 Access Denied', self::JSON, 'SAMEORIGIN', $changed],
		];
	}

	public function testAddedHeader(): void
	{
		Assert::same([], self::filter(self::fetchHeaders(true, null), 'X-Request-Id'));
		Assert::same(['42'], self::filter(self::fetchHeaders(true, 'add'), 'X-Request-Id'));
	}

	/**
	 * @return list<string>
	 */
	private static function fetchHeaders(bool $presenter, ?string $middleware): array
	{
		return HttpServer::fetchHeaders(
			__DIR__ . '/../Fixtures/sendNette.php',
			array_filter(['presenter' => $presenter ? 1 : null, 'middleware' => $middleware], static fn (int|string|null $value): bool => $value !== null)
		);
	}

	/**
	 * @param list<string> $headers
	 * @return list<string>
	 */
	private static function filter(array $headers, string $name): array
	{
		$values = [];

		foreach ($headers as $header) {
			if (stripos($header, $name . ':') === 0) {
				$values[] = ltrim(substr($header, strlen($name) + 1));
			}
		}

		return $values;
	}

}

(new SendNetteResponseTest())->run();
