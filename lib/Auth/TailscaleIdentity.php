<?php

declare(strict_types=1);

namespace OCA\TailscaleSftp\Auth;

use OCA\Files_External\Lib\Auth\AuthMechanism;
use OCA\Files_External\Lib\StorageConfig;
use OCP\IUser;

/**
 * Authentication through the tailnet identity of this Nextcloud node.
 *
 * Tailscale SSH authorises the session from the tailnet policy, so no secret
 * is stored. phpseclib tries the SSH "none" method first, which Tailscale SSH
 * accepts when the policy action is "accept". The placeholder below is not a
 * secret; it only makes the stock SFTP storage call login() at all.
 */
class TailscaleIdentity extends AuthMechanism {
	public const SCHEME_TAILSCALE = 'tailscale';
	private const PLACEHOLDER = 'tailscale-identity';

	public function __construct() {
		$this
			->setIdentifier('tailscale::identity')
			->setScheme(self::SCHEME_TAILSCALE)
			->setText('Tailscale-Identität (kein Passwort)')
			->addParameters([]);
	}

	public function manipulateStorageConfig(StorageConfig &$storage, ?IUser $user = null) {
		$storage->setBackendOption('password', self::PLACEHOLDER);
	}
}
