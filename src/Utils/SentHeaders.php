<?php declare(strict_types = 1);

namespace Contributte\Psr7\Utils;

/**
 * @internal
 */
final class SentHeaders
{

	/**
	 * Get all values of the header which PHP is going to send, Nette response returns only the last one
	 *
	 * @return list<string>
	 */
	public static function getSentValues(string $name): array
	{
		$values = [];

		foreach (headers_list() as $header) {
			$parts = explode(':', $header, 2);

			if (isset($parts[1]) && strcasecmp($parts[0], $name) === 0) {
				$values[] = trim($parts[1]);
			}
		}

		return $values;
	}

}
