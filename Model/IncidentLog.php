<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Model;

use Genaker\SecuritySave\Model\ResourceModel\IncidentLog as IncidentLogResource;
use Magento\Framework\Model\AbstractModel;

class IncidentLog extends AbstractModel
{
    protected function _construct(): void
    {
        $this->_init(IncidentLogResource::class);
    }
}
