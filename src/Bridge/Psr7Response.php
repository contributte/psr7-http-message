<?php declare(strict_types = 1);

namespace Contributte\Psr7\Bridge;

use Nette\Application\Response as ApplicationResponse;
use Nette\Http\IRequest;
use Nette\Http\IResponse;
use Override;
use Psr\Http\Message\ResponseInterface;

class Psr7Response implements ApplicationResponse
{

	public function __construct(
		private readonly ResponseInterface $response,
	)
	{
	}

	public function getResponse(): ResponseInterface
	{
		return $this->response;
	}

	#[Override]
	public function send(IRequest $httpRequest, IResponse $httpResponse): void
	{
		$this->sendHeaders($httpResponse);
		// Status must be sent after headers, PHP changes it when some of them are sent (e.g. Location or WWW-Authenticate)
		$this->sendStatus($httpResponse);
		$this->sendBody();
	}

	protected function sendStatus(IResponse $httpResponse): void
	{
		$httpResponse->setCode($this->response->getStatusCode(), $this->response->getReasonPhrase());
	}

	protected function sendHeaders(IResponse $httpResponse): void
	{
		foreach ($this->response->getHeaders() as $name => $values) {
			foreach ($values as $value) {
				$httpResponse->setHeader($name, $value);
			}
		}
	}

	protected function sendBody(): void
	{
		$stream = $this->response->getBody();
		// Non-seekable stream (e.g. generated content) is sent from its current position
		if ($stream->isSeekable()) {
			$stream->rewind();
		}

		while (!$stream->eof()) {
			echo $stream->read(8192);
		}
	}

}
