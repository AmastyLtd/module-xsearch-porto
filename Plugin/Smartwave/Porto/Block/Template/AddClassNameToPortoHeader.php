<?php

declare(strict_types=1);

namespace Amasty\XsearchPorto\Plugin\Smartwave\Porto\Block\Template;

use Amasty\Xsearch\Model\Config as XsearchConfig;
use Amasty\XsearchPorto\Model\ConfigProvider;
use Magento\Framework\View\Element\AbstractBlock;

class AddClassNameToPortoHeader
{
    private const BLOCK_NAME_PORTO = 'porto_header';
    private const CLASS_NAME = 'amsearch-full-width';
    private const HEADER_CLASS = 'page-header';

    public function __construct(
        private readonly XsearchConfig $xsearchConfig,
        private readonly ConfigProvider $configProvider
    ) {
    }

    public function afterToHtml(AbstractBlock $subject, string $result): string
    {
        if ($result === ''
            || $subject->getNameInLayout() !== self::BLOCK_NAME_PORTO
            || !$this->configProvider->canShowAmastyXsearch()
            || !$this->xsearchConfig->isFullScreenEnabled()
        ) {
            return $result;
        }

        return str_replace(
            self::HEADER_CLASS,
            self::HEADER_CLASS . ' ' . self::CLASS_NAME,
            $result
        );
    }
}
