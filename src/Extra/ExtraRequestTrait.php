<?php declare(strict_types = 1);

namespace Contributte\Psr7\Extra;

use Contributte\Psr7\Psr7Stream;
use Contributte\Psr7\Psr7Uri;
use Nette\Utils\Json;

/**
 * @method Psr7Stream getBody()
 */
trait ExtraRequestTrait
{

	public function getContents(): string
	{
		return $this->getBody()->getContents();
	}

	/**
	 * Read whole body and leave the stream rewound, non-seekable stream is read from its current position (and consumed)
	 */
	public function getContentsCopy(): string
	{
		$body = $this->getBody();

		if (!$body->isSeekable()) {
			return $body->getContents();
		}

		$body->rewind();

		try {
			return $body->getContents();
		} finally {
			$body->rewind();
		}
	}

	public function getJsonBody(bool $assoc = true): mixed
	{
		return Json::decode($this->getContents(), forceArrays: $assoc);
	}

	/**
	 * Decode whole body and leave the stream rewound, non-seekable stream is read from its current position (and consumed)
	 */
	public function getJsonBodyCopy(bool $assoc = true): mixed
	{
		return Json::decode($this->getContentsCopy(), forceArrays: $assoc);
	}

	public function withNewUri(string $uri): static
	{
		return $this->withUri(new Psr7Uri($uri));
	}

}
