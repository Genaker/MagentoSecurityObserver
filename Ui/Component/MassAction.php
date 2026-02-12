<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Ui\Component;

use Magento\Ui\Component\MassAction as MassActionComponent;

class MassAction extends MassActionComponent
{
    private const SELECT_PROVIDER = 'security_save_incident_listing.security_save_incident_listing.security_save_incident_columns.ids';

    public function prepare(): void
    {
        $config = $this->getData('config');
        if (empty($config['selectProvider'])) {
            $config['selectProvider'] = self::SELECT_PROVIDER;
            $this->setData('config', $config);
        }
        parent::prepare();
    }
}
