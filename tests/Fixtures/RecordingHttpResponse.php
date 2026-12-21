<?php declare(strict_types = 1);

namespace Tests\Fixtures;

use DateTimeInterface;
use Nette\Http\IResponse;

/**
 * Records set and added headers instead of sending them
 */
final class RecordingHttpResponse implements IResponse
{

	/** @var list<array{string, string, string}> */
	public array $calls = [];

	private int $code = self::S200_OK;

	public function setCode(int $code, ?string $reason = null): static
	{
		$this->code = $code;

		return $this;
	}

	public function getCode(): int
	{
		return $this->code;
	}

	public function setHeader(string $name, string $value): static
	{
		$this->calls[] = ['set', $name, $value];

		return $this;
	}

	public function addHeader(string $name, string $value): static
	{
		$this->calls[] = ['add', $name, $value];

		return $this;
	}

	public function setContentType(string $type, ?string $charset = null): static
	{
		return $this->setHeader('Content-Type', $type . ($charset !== null ? '; charset=' . $charset : ''));
	}

	public function redirect(string $url, int $code = self::S302_Found): void
	{
		$this->setCode($code);
		$this->setHeader('Location', $url);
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
		return null;
	}

	/**
	 * @return array<string, string>
	 */
	public function getHeaders(): array
	{
		return [];
	}

	public function setCookie(
		string $name,
		string $value,
		string|int|DateTimeInterface|null $expire,
		?string $path = null,
		?string $domain = null,
		?bool $secure = null,
		?bool $httpOnly = null,
	): static
	{
		return $this;
	}

	public function deleteCookie(string $name, ?string $path = null, ?string $domain = null, ?bool $secure = null): void
	{
		// Cookies are not recorded
	}

}
