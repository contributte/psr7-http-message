<?php declare(strict_types = 1);

namespace Contributte\Psr7\App;

use Psr\Http\Message\ResponseInterface;

class Micro
{

	public function send(ResponseInterface $response): ResponseInterface
	{
		$this->sendHeaders($response);
		// Status must be sent after headers, PHP changes it when some of them are sent (e.g. Location or WWW-Authenticate)
		$this->sendStatus($response);
		$this->sendBody($response);

		return $response;
	}

	protected function sendStatus(ResponseInterface $response): void
	{
		$version = $response->getProtocolVersion();
		$status = $response->getStatusCode();
		$phrase = $response->getReasonPhrase();
		header(sprintf('HTTP/%s %s %s', $version, $status, $phrase));
	}

	protected function sendHeaders(ResponseInterface $response): void
	{
		foreach ($response->getHeaders() as $name => $values) {
			$this->sendHeader($name, $values);
		}
	}

	/**
	 * @param string[] $values
	 */
	protected function sendHeader(string $name, array $values): void
	{
		$name = str_replace('-', ' ', $name);
		$name = ucwords($name);
		$name = str_replace(' ', '-', $name);
		foreach ($values as $value) {
			header(sprintf('%s: %s', $name, $value), false);
		}
	}

	protected function sendBody(ResponseInterface $response): void
	{
		$stream = $response->getBody();
		// Non-seekable stream (e.g. generated content) is sent from its current position
		if ($stream->isSeekable()) {
			$stream->rewind();
		}

		while (!$stream->eof()) {
			echo $stream->read(8192);
		}
	}

}
