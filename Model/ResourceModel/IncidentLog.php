<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class IncidentLog extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('genaker_securitysave_incident_log', 'incident_id');
    }
}
