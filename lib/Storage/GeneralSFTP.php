<?php

declare(strict_types=1);

namespace OCA\TailscaleSftp\Storage;

use OCA\Files_External\Lib\Storage\SFTP;

/**
 * Stock files_external SFTP storage with optional strict host key checking.
 *
 * When the backend option "strict_host_key" is enabled, a host whose key is
 * not yet in the files_external known-hosts store is rejected instead of
 * being trusted on first use. A changed key is always rejected by the stock
 * class. Without the option the behaviour is identical to the stock class,
 * so existing Tailscale SSH mounts keep working unchanged. The storage id is
 * inherited from the stock class ("sftp::user@host/root").
 *
 * The user name comes from the backend option "user" (used by Tailscale
 * identity mounts) or, for password and SSH key authentication, from the
 * "Login" field of the authentication method, which is stored under the same
 * option name "user".
 */
class GeneralSFTP extends SFTP {
	private bool $strictHostKey;

	public function __construct(array $parameters) {
		$strict = $parameters['strict_host_key'] ?? false;
		$this->strictHostKey = filter_var($strict, FILTER_VALIDATE_BOOLEAN);

		parent::__construct($parameters);
	}

	#[\Override]
	public function getConnection(): \phpseclib3\Net\SFTP {
		if ($this->strictHostKey && $this->client === null) {
			$host = (new \ReflectionProperty(SFTP::class, 'host'))->getValue($this);
			$known = $this->readHostKeys();
			if (!is_array($known) || !array_key_exists($host, $known)) {
				throw new \Exception('Host key of ' . $host . ' is not known (strict host key checking)');
			}
		}
		return parent::getConnection();
	}
}
