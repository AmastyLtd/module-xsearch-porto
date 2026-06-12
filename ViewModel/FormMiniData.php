<?php

declare(strict_types=1);

namespace Amasty\XsearchPorto\ViewModel;

use Amasty\Xsearch\Model\Config;
use Amasty\Xsearch\ViewModel\FormMiniData as XsearchFormMiniData;
use Amasty\XsearchPorto\Model\PortoModule;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\Url\Helper\Data;
use Magento\Framework\UrlInterface;

class FormMiniData extends XsearchFormMiniData
{
    private const PORTO_VERSION_WITHOUT_LABEL = '4.0.0';

    public function __construct(
        Data $urlHelper,
        SerializerInterface $jsonSerializer,
        Config $moduleConfigProvider,
        UrlInterface $urlBuilder,
        private readonly PortoModule $portoModule
    ) {
        parent::__construct($urlHelper, $jsonSerializer, $moduleConfigProvider, $urlBuilder);
    }

    public function getPortoThemeVersion(): ?string
    {
        return $this->portoModule->getVersion();
    }

    public function shouldShowSearchLabel(): bool
    {
        $portoVersion = $this->getPortoThemeVersion();

        return !empty($portoVersion)
            && version_compare($portoVersion, self::PORTO_VERSION_WITHOUT_LABEL, '<');
    }
}
