<?php declare(strict_types = 1);

namespace Tests\Cases;

use Contributte\Psr7\Exception\Logical\InvalidStateException;
use Contributte\Psr7\Psr7ServerRequest;
use Contributte\Psr7\Psr7ServerRequestFactory;
use Contributte\Psr7\Psr7UploadedFile;
use GuzzleHttp\Psr7\Uri;
use Nette\Http\FileUpload;
use stdClass;
use Tester\Assert;
use Tester\TestCase;

require_once __DIR__ . '/../bootstrap.php';

class Psr7ServerRequestTest extends TestCase
{

	private Psr7ServerRequest $request;

	public function testOf(): void
	{
		$this->request = $this->request
			->withHeader('X-Foo', 'bar')
			->withMethod('PUT');

		Assert::equal('PUT', $this->request->getMethod());

		$clone = Psr7ServerRequest::of($this->request);

		Assert::equal('PUT', $clone->getMethod());
	}

	public function testWithAttributes(): void
	{
		$this->request = $this->request
			->withAttributes(['X-Foo' => 'bar', 'X-Bar' => 'baz']);

		Assert::equal('GET', $this->request->getMethod());
		Assert::equal('bar', $this->request->getAttribute('X-Foo'));
		Assert::equal('baz', $this->request->getAttribute('X-Bar'));
	}

	public function testNormalizeNetteFiles(): void
	{
		$values = [
			'name' => 'foo',
			'size' => 4096,
			'tmp_name' => __DIR__ . '/../Fixtures/bar.txt',
			'error' => UPLOAD_ERR_OK,
		];
		$file1 = new FileUpload($values);
		$file2 = new FileUpload($values);
		$file3 = null;
		$file4 = new FileUpload($values);
		$file5 = null;
		$file6 = new FileUpload($values);

		$passed = [
			'avatar' => $file1,
			'photos' => [
				$file2,
				$file3,
				$file4,
			],
			'empty' => $file5,
			'document' => $file6,
		];

		$normalized = Psr7ServerRequest::normalizeNetteFiles($passed);

		Assert::same(['avatar', 'photos', 'document'], array_keys($normalized));
		Assert::type(Psr7UploadedFile::class, $normalized['avatar']);
		Assert::type(Psr7UploadedFile::class, $normalized['document']);
		Assert::type('array', $normalized['photos']);
		Assert::same([0, 2], array_keys($normalized['photos']));
		Assert::type(Psr7UploadedFile::class, $normalized['photos'][0]);
		Assert::type(Psr7UploadedFile::class, $normalized['photos'][2]);
	}

	public function testNormalizeNetteFilesInvalid(): void
	{
		Assert::throws(static function (): void {
			Psr7ServerRequest::normalizeNetteFiles([new stdClass()]);
		}, \InvalidArgumentException::class, 'Invalid value in files specification');
	}

	public function testGetQueryParam(): void
	{
		$_GET['foo'] = 'bar';
		$this->request = Psr7ServerRequestFactory::fromSuperGlobal();

		Assert::true($this->request->hasQueryParam('foo'));
		Assert::equal('bar', $this->request->getQueryParam('foo'));
		Assert::equal('baz', $this->request->getQueryParam('foobar', 'baz'));

		Assert::throws(function (): void {
			$this->request->getQueryParam('baz');
		}, InvalidStateException::class, 'No query parameter "baz" found');
	}

	public function testOfKeepsParsedBodyAndDerivedTarget(): void
	{
		$clone = Psr7ServerRequest::of($this->request->withParsedBody(['foo' => 'bar'])->withUri(new Uri('https://example.com/foo')));

		Assert::same(['foo' => 'bar'], $clone->getParsedBody());
		Assert::same('/bar', $clone->withUri(new Uri('https://example.com/bar'))->getRequestTarget());
		Assert::same('*', Psr7ServerRequest::of($this->request->withRequestTarget('*'))->getRequestTarget());
	}

	public function testMissingNetteRequest(): void
	{
		Assert::exception(fn () => Psr7ServerRequest::fromGlobals()->getHttpRequest(), InvalidStateException::class);
		Assert::exception(fn () => Psr7ServerRequest::fromGlobals()->getApplicationRequest(), InvalidStateException::class);
	}

	protected function setUp(): void
	{
		parent::setUp();

		$this->request = Psr7ServerRequestFactory::fromGlobal();
	}

}

(new Psr7ServerRequestTest())->run();
