<?php declare(strict_types = 1);

namespace Contributte\Psr7;

use Contributte\Psr7\Extra\ExtraRequestTrait;
use Contributte\Psr7\Nette\NetteRequestTrait;
use GuzzleHttp\Psr7\Request;
use Psr\Http\Message\RequestInterface;

class Psr7Request extends Request
{

	use ExtraRequestTrait;
	use NetteRequestTrait;

	public static function of(RequestInterface $request): RequestInterface
	{
		$new = new self(
			$request->getMethod(),
			$request->getUri(),
			$request->getHeaders(),
			$request->getBody(),
			$request->getProtocolVersion()
		);

		// Request target derived from URI is not pinned, so it follows later URI changes
		if ($request->getRequestTarget() !== $new->getRequestTarget()) {
			$new = $new->withRequestTarget($request->getRequestTarget());
		}

		return $new;
	}

}
