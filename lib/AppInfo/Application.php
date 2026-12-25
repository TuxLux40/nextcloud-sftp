<?php

declare(strict_types=1);

namespace OCA\TailscaleSftp\AppInfo;

use OCA\Files_External\Lib\Config\IAuthMechanismProvider;
use OCA\Files_External\Lib\Config\IBackendProvider;
use OCA\Files_External\Service\BackendService;
use OCA\TailscaleSftp\Auth\TailscaleIdentity;
use OCA\TailscaleSftp\Backend\TailscaleSFTP;
use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;
use OCP\EventDispatcher\IEventDispatcher;

class Application extends App implements IBootstrap, IBackendProvider, IAuthMechanismProvider {
	public const APP_ID = 'tailscale_sftp';

	public function __construct(array $urlParams = []) {
		parent::__construct(self::APP_ID, $urlParams);
	}

	public function register(IRegistrationContext $context): void {
	}

	public function boot(IBootContext $context): void {
		$context->injectFn(function (IEventDispatcher $dispatcher): void {
			$dispatcher->addListener('OCA\\Files_External::loadAdditionalBackends', function (): void {
				$backendService = \OCP\Server::get(BackendService::class);
				$backendService->registerBackendProvider($this);
				$backendService->registerAuthMechanismProvider($this);
			});
		});
	}

	public function getBackends() {
		return [$this->getContainer()->get(TailscaleSFTP::class)];
	}

	public function getAuthMechanisms() {
		return [$this->getContainer()->get(TailscaleIdentity::class)];
	}
}
