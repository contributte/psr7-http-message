<?php declare(strict_types = 1);

namespace Tests\Cases;

use Contributte\Psr7\Psr7ResponseWrapper;
use GuzzleHttp\Psr7\Response;
use Tester\Assert;
use Tester\TestCase;

require_once __DIR__ . '/../bootstrap.php';

class Psr7ResponseWrapperTest extends TestCase
{

	public function testWithHeaderIsImmutable(): void
	{
		$response = new Psr7ResponseWrapper(new Response());
		$new = $response->withHeader('X-Foo', 'bar');

		Assert::notSame($response, $new);
		Assert::false($response->hasHeader('X-Foo'));
		Assert::same('bar', $new->getHeaderLine('X-Foo'));
	}

}

(new Psr7ResponseWrapperTest())->run();
