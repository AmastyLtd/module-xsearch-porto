<?php

declare(strict_types=1);

namespace Amasty\XsearchPorto\Model;

use Amasty\Base\Model\ConfigProviderAbstract;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Module\Manager;

class ConfigProvider extends ConfigProviderAbstract
{
    public const XML_PATH_SEARCH_TYPE = 'header/search_type';
    public const ADVANCED_SEARCH_TYPE_ID = '2';

    /**
     * @var string
     */
    protected $pathPrefix = 'porto_settings/';

    public function __construct(
        private readonly Manager $moduleManager,
        ScopeConfigInterface $scopeConfig,
        private readonly StoreThemeMapper $storeThemeMapper
    ) {
        parent::__construct($scopeConfig);
    }

    public function isAdvancedSearchEnabled(): bool
    {
        return $this->moduleManager->isEnabled('Amasty_Xsearch');
    }

    public function getSearchType(?int $storeId = null): string
    {
        return (string)$this->getValue(self::XML_PATH_SEARCH_TYPE, $storeId);
    }

    public function canShowAmastyXsearch(): bool
    {
        return $this->isAdvancedSearchEnabled()
            && $this->storeThemeMapper->isCurrentThemePorto()
            && $this->getSearchType() == self::ADVANCED_SEARCH_TYPE_ID;
    }
}
