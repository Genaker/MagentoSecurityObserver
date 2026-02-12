<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Controller\Adminhtml\Incident;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    const ADMIN_RESOURCE = 'Genaker_SecuritySave::incident_log';

    public function __construct(
        Context $context,
        private readonly PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
    }

    public function execute()
    {
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Genaker_SecuritySave::incident_log');
        $resultPage->getConfig()->getTitle()->prepend(__('Security Save Incident Log'));

        return $resultPage;
    }
}
