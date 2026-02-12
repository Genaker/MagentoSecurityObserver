<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Model\ResourceModel\IncidentLog;

use Genaker\SecuritySave\Model\IncidentLog;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(IncidentLog::class, \Genaker\SecuritySave\Model\ResourceModel\IncidentLog::class);
    }
}
