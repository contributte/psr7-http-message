<?php declare(strict_types = 1);

namespace Contributte\Psr7\Nette;

use Contributte\Psr7\Exception\Logical\InvalidStateException;
use Nette\Application\Request as ApplicationRequest;
use Nette\Http\IRequest as HttpRequest;

trait NetteRequestTrait
{

	protected ?HttpRequest $httpRequest = null;

	protected ?ApplicationRequest $applicationRequest = null;

	public function getHttpRequest(): HttpRequest
	{
		if ($this->httpRequest === null) {
			throw new InvalidStateException('Nette HTTP request is not set, create request by Psr7ServerRequestFactory::fromNette()');
		}

		return $this->httpRequest;
	}

	public function withHttpRequest(HttpRequest $request): static
	{
		$new = clone $this;
		$new->httpRequest = $request;

		return $new;
	}

	public function getApplicationRequest(): ApplicationRequest
	{
		if ($this->applicationRequest === null) {
			throw new InvalidStateException('Nette application request is not set');
		}

		return $this->applicationRequest;
	}

	public function withApplicationRequest(ApplicationRequest $request): static
	{
		$new = clone $this;
		$new->applicationRequest = $request;

		return $new;
	}

}
