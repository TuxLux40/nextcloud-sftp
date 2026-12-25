<?php

declare(strict_types=1);

namespace OCA\TailscaleSftp\Backend;

use OCA\Files_External\Lib\Auth\AuthMechanism;
use OCA\Files_External\Lib\Backend\Backend;
use OCA\Files_External\Lib\DefinitionParameter;
use OCA\TailscaleSftp\Auth\TailscaleIdentity;

/**
 * General SFTP storage (standard OpenSSH servers and Tailscale SSH).
 *
 * The backend identifier stays "tailscale_sftp" for compatibility with
 * existing mounts. It uses GeneralSFTP, a thin subclass of the stock
 * files_external SFTP storage that adds the optional strict host key check
 * and otherwise behaves exactly like the stock class.
 */
class TailscaleSFTP extends Backend {
	public function __construct() {
		$this
			->setIdentifier('tailscale_sftp')
			->setStorageClass('\OCA\TailscaleSftp\Storage\GeneralSFTP')
			->setText('SFTP (OpenSSH / Tailscale)')
			->addParameters([
				new DefinitionParameter('host', 'Host (Hostname, IP oder Tailnet-MagicDNS-Name)'),
				(new DefinitionParameter('user', 'Benutzer auf dem Ziel (bei Passwort/Schlüssel optional, falls dort ein Login angegeben ist)'))
					->setFlag(DefinitionParameter::FLAG_OPTIONAL),
				(new DefinitionParameter('port', 'Port (Standard 22)'))
					->setFlag(DefinitionParameter::FLAG_OPTIONAL),
				(new DefinitionParameter('root', 'Stammverzeichnis'))
					->setFlag(DefinitionParameter::FLAG_OPTIONAL),
				(new DefinitionParameter('strict_host_key', 'Strikte Host-Key-Prüfung (nur bereits bekannte Hosts zulassen)'))
					->setType(DefinitionParameter::VALUE_BOOLEAN)
					->setFlag(DefinitionParameter::FLAG_OPTIONAL),
			])
			->addAuthScheme(AuthMechanism::SCHEME_PASSWORD)
			->addAuthScheme(AuthMechanism::SCHEME_PUBLICKEY)
			->addAuthScheme(TailscaleIdentity::SCHEME_TAILSCALE);
	}
}
