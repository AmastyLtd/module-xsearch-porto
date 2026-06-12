<?php

declare(strict_types=1);

namespace Amasty\XsearchPorto\Model\Config\Settings\Header\Search;

class Type
{
    public function toOptionArray(): array
    {
        return [
            ['value' => '1', 'label' => __('Magento Search Mini Form')],
            ['value' => '2', 'label' => __('Amasty Advanced Search')],
        ];
    }

    public function toArray(): array
    {
        return [
            '1' => __('Magento Search Mini Form'),
            '2' => __('Amasty Advanced Search'),
        ];
    }
}
