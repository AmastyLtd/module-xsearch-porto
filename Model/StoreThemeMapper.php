<?php

declare(strict_types=1);

namespace Amasty\XsearchPorto\Model;

use Amasty\Base\Observer\AddBodyClassName;
use Magento\Framework\View\DesignInterface;
use Magento\Framework\View\Design\ThemeInterface;

class StoreThemeMapper
{
    public function __construct(
        private readonly DesignInterface $design
    ) {
    }

    public function isCurrentThemePorto(): bool
    {
        $currentTheme = $this->design->getDesignTheme();

        return $this->isCurrentThemeSmartwave($currentTheme->getCode())
            || $this->isParentThemePorto($currentTheme);
    }

    private function isParentThemePorto(ThemeInterface $theme): bool
    {
        if ($parentTheme = $theme->getParentTheme()) {
            return $this->isCurrentThemeSmartwave($parentTheme->getCode());
        }

        return false;
    }

    private function isCurrentThemeSmartwave(?string $code): bool
    {
        if ($code) {
            return str_contains($code, AddBodyClassName::SMARTWAVE_PORTO_CODE);
        }

        return false;
    }
}
