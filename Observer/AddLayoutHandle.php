<?php

declare(strict_types=1);

namespace Amasty\XsearchPorto\Observer;

use Amasty\XsearchPorto\Model\ConfigProvider;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\View\Layout;

class AddLayoutHandle implements ObserverInterface
{
    public const HANDLE = 'amasty_xsearch_porto';

    public function __construct(
        private readonly ConfigProvider $configProvider
    ) {
    }

    public function execute(Observer $observer): void
    {
        if (!$this->configProvider->canShowAmastyXsearch()) {
            return;
        }

        $layout = $observer->getData('layout');
        if (!$layout instanceof Layout) {
            return;
        }

        $layout->getUpdate()->addHandle(self::HANDLE);
    }
}
