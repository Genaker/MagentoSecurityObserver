<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Model\Config\Backend;

use Magento\Framework\App\Config\Value;
use Magento\Framework\Exception\LocalizedException;

class Patterns extends Value
{
    public function beforeSave(): Patterns
    {
        $value = (string) $this->getValue();
        if (trim($value) !== '') {
            $decoded = json_decode($value, true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
                throw new LocalizedException(__('Patterns must be valid JSON array.'));
            }
        }
        return parent::beforeSave();
    }
}
