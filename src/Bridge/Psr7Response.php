<?php declare(strict_types = 1);

namespace Contributte\Psr7\Bridge;

use Contributte\Psr7\Utils\SentHeaders;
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
		$this->sendStatus($httpResponse);
		$this->sendHeaders($httpResponse);
		$this->sendBody();
	}

	protected function sendStatus(IResponse $httpResponse): void
	{
		$httpResponse->setCode($this->response->getStatusCode(), $this->response->getReasonPhrase());
	}

	protected function sendHeaders(IResponse $httpResponse): void
	{
		foreach ($this->response->getHeaders() as $name => $values) {
			// The first value replaces the previously set header, the others are added, cookies are always added
			$replace = strcasecmp($name, 'Set-Cookie') !== 0;

			if (!$replace) {
				// Cookies already set (e.g. those copied from the Nette response) must not be sent again
				$values = array_diff($values, SentHeaders::getSentValues($name));
			}

			foreach ($values as $value) {
				if ($replace) {
					$httpResponse->setHeader($name, $value);
					$replace = false;
				} else {
					$httpResponse->addHeader($name, $value);
				}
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
