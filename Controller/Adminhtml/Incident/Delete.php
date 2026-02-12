<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Controller\Adminhtml\Incident;

use Genaker\SecuritySave\Model\IncidentLog;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Controller\ResultFactory;

class Delete extends Action
{
    const ADMIN_RESOURCE = 'Genaker_SecuritySave::incident_log';

    public function __construct(
        Context $context,
        private readonly IncidentLog $incidentLog
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $id = (int) $this->getRequest()->getParam('incident_id');
        if (!$id) {
            $this->messageManager->addErrorMessage(__('Invalid incident ID.'));
            return $this->resultRedirectFactory->create()->setPath('*/*/');
        }

        try {
            $this->incidentLog->load($id);
            if ($this->incidentLog->getId()) {
                $this->incidentLog->delete();
                $this->messageManager->addSuccessMessage(__('Incident deleted.'));
            }
        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage($e->getMessage());
        }

        return $this->resultRedirectFactory->create()->setPath('*/*/');
    }
}
