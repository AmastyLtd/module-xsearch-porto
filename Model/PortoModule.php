<?php

declare(strict_types=1);

namespace Amasty\XsearchPorto\Model;

use Magento\Framework\App\CacheInterface;
use Magento\Framework\Composer\ComposerInformation;
use Magento\Framework\Module\ModuleListInterface;

class PortoModule
{
    public const CACHE_TAG = 'porto_module_version';
    public const COMPOSER_PACKAGE_NAME = 'smartwave/module-porto';
    public const MODULE_NAME = 'Smartwave_Porto';

    public function __construct(
        private readonly CacheInterface $cache,
        private readonly ComposerInformation $composerInformation,
        private readonly ModuleListInterface $moduleList
    ) {
    }

    public function getVersion(): ?string
    {
        $cachedValue = $this->cache->load(self::CACHE_TAG);
        if ($cachedValue !== false) {
            return $cachedValue;
        }

        $version = $this->getPortoPackageVersion();
        if ($version) {
            $this->cache->save($version, self::CACHE_TAG, [self::CACHE_TAG]);

            return $version;
        }

        return null;
    }

    private function getPortoPackageVersion(): ?string
    {
        $version = $this->getVersionFromComposer();
        if ($version !== null) {
            return $version;
        }

        return $this->getVersionFromModuleXml();
    }

    private function getVersionFromModuleXml(): ?string
    {
        return $this->moduleList->has(self::MODULE_NAME)
            ? ($this->moduleList->getOne(self::MODULE_NAME)['setup_version'] ?? null)
            : null;
    }

    private function getVersionFromComposer(): ?string
    {
        return $this->composerInformation
            ->getInstalledMagentoPackages()[self::COMPOSER_PACKAGE_NAME]['version'] ?? null;
    }
}
