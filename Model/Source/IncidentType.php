<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Model\Source;

use Magento\Framework\Data\OptionSourceInterface;

class IncidentType implements OptionSourceInterface
{
    public const SAVE_CHECK = 'save_check';

    public function toOptionArray(): array
    {
        return [
            ['value' => self::SAVE_CHECK, 'label' => __('Save Check')],
        ];
    }
}
