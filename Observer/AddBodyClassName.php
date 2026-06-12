<?php

namespace Amasty\XsearchPorto\Observer;

use Amasty\XsearchPorto\Model\StoreThemeMapper;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\Page\Config;
use Psr\Log\LoggerInterface;

class AddBodyClassName implements ObserverInterface
{
    public const AMASTY_PORTO_CLASS_COMPATIBILITY = 'am-porto-cmtb';

    public function __construct(
        private readonly Config $pageConfig,
        private readonly StoreThemeMapper     $storeThemeMapper,
        private readonly LoggerInterface $logger
    ) {
    }

    /**
     * @param Observer $observer
     * @return void
     * @SuppressWarnings(PHPMD.UnusedFormalParameter)
     */
    public function execute(Observer $observer): void
    {
        if ($this->storeThemeMapper->isCurrentThemePorto()) {
            try {
                $bodyClass = $this->pageConfig->getElementAttribute(
                    Config::ELEMENT_TYPE_BODY,
                    Config::BODY_ATTRIBUTE_CLASS
                );
                if (strpos($bodyClass, self::AMASTY_PORTO_CLASS_COMPATIBILITY) === false) {
                    $this->pageConfig->addBodyClass(self::AMASTY_PORTO_CLASS_COMPATIBILITY);
                }
            } catch (\Exception $exception) {
                $this->logger->critical($exception);
            }
        }
    }
}
