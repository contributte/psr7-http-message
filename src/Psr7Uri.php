<?php declare(strict_types = 1);

namespace Contributte\Psr7;

use Contributte\Psr7\Exception\Logical\InvalidStateException;
use GuzzleHttp\Psr7\Uri;
use Nette\Http\UrlScript;

class Psr7Uri extends Uri
{

	protected ?UrlScript $urlScript = null;

	public function getUrlScript(): UrlScript
	{
		if ($this->urlScript === null) {
			throw new InvalidStateException('Nette URL script is not set');
		}

		return $this->urlScript;
	}

	public function withUrlScript(UrlScript $url): static
	{
		$new = clone $this;
		$new->urlScript = $url;

		return $new;
	}

}
