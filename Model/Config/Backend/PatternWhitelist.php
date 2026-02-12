<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Model\Config\Backend;

use Magento\Framework\App\Config\Value;

class PatternWhitelist extends Value
{
    public function beforeSave(): PatternWhitelist
    {
        $v = $this->getValue();
        if ($v !== null && $v !== '') {
            $list = array_filter(array_map('trim', preg_split('/[\s,]+/', $v)));
            $this->setValue(implode(',', $list));
        }
        return parent::beforeSave();
    }
}
