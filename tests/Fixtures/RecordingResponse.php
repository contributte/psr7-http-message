<?php declare(strict_types = 1);

namespace Tests\Fixtures;

use DateTimeInterface;
use Nette\Http\IResponse;

/**
 * Nette response which records everything what would be sent
 */
final class RecordingResponse implements IResponse
{

	/** @var list<string> */
	public array $calls = [];

	/**
	 * @param array<string, string> $headers
	 */
	public function __construct(
		private int $code = 200,
		private readonly array $headers = [],
	)
	{
	}

	public function setCode(int $code, ?string $reason = null): static
	{
		$this->code = $code;
		$this->calls[] = trim('code ' . $code . ' ' . $reason);

		return $this;
	}

	public function getCode(): int
	{
		return $this->code;
	}

	public function setHeader(string $name, ?string $value): static
	{
		$this->calls[] = 'set ' . $name . ': ' . $value;

		return $this;
	}

	public function addHeader(string $name, string $value): static
	{
		$this->calls[] = 'add ' . $name . ': ' . $value;

		return $this;
	}

	public function setContentType(string $type, ?string $charset = null): static
	{
		return $this;
	}

	public function redirect(string $url, int $code = self::S302_Found): void
	{
		// Not needed
	}

	public function setExpiration(?string $expire): static
	{
		return $this;
	}

	public function isSent(): bool
	{
		return false;
	}

	public function getHeader(string $header): ?string
	{
		return $this->headers[$header] ?? null;
	}

	/**
	 * @return array<string, string>
	 */
	public function getHeaders(): array
	{
		return $this->headers;
	}

	public function setCookie(
		string $name,
		string $value,
		string|int|DateTimeInterface|null $expire,
		?string $path = null,
		?string $domain = null,
		?bool $secure = null,
		?bool $httpOnly = null,
		?string $sameSite = null,
	): static
	{
		return $this;
	}

	public function deleteCookie(string $name, ?string $path = null, ?string $domain = null, ?bool $secure = null): void
	{
		// Not needed
	}

}
