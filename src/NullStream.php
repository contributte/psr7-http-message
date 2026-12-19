<?php declare(strict_types = 1);

namespace Contributte\Psr7;

use Override;
use Psr\Http\Message\StreamInterface;
use RuntimeException;

class NullStream implements StreamInterface
{

	#[Override]
	public function getContents(): string
	{
		return '';
	}

	#[Override]
	public function close(): void
	{
		// Noop
	}

	/**
	 * @return resource|null
	 * @phpcsSuppress SlevomatCodingStandard.TypeHints.TypeHintDeclaration.MissingReturnTypeHint
	 */
	#[Override]
	public function detach()
	{
		$this->close();

		return null;
	}

	#[Override]
	public function getSize(): int
	{
		return 0;
	}

	#[Override]
	public function isReadable(): bool
	{
		return false;
	}

	#[Override]
	public function isWritable(): bool
	{
		return false;
	}

	#[Override]
	public function isSeekable(): bool
	{
		return false;
	}

	#[Override]
	public function rewind(): void
	{
		// Noop
	}

	#[Override]
	public function seek(int $offset, int $whence = SEEK_SET): void
	{
		// Noop
	}

	#[Override]
	public function eof(): bool
	{
		return true;
	}

	#[Override]
	public function tell(): int
	{
		throw new RuntimeException('Null streams cannot tell position');
	}

	#[Override]
	public function read(int $length): string
	{
		throw new RuntimeException('Null streams cannot read');
	}

	#[Override]
	public function write(string $data): int
	{
		throw new RuntimeException('Null streams cannot write');
	}

	#[Override]
	public function getMetadata(?string $key = null): mixed
	{
		return null;
	}

	#[Override]
	public function __toString(): string
	{
		return $this->getContents();
	}

}
