<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Observer;

use Genaker\SecuritySave\Model\Config;
use Genaker\SecuritySave\Model\IncidentLogger;
use Genaker\SecuritySave\Service\SaveChecker;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Model\AbstractModel;
use Psr\Log\LoggerInterface;

class ModelSaveAfter implements ObserverInterface
{
    public function __construct(
        private readonly Config $config,
        private readonly SaveChecker $saveChecker,
        private readonly IncidentLogger $incidentLogger,
        private readonly LoggerInterface $logger
    ) {
    }

    public function execute(Observer $observer): void
    {
        $object = $observer->getEvent()->getObject();
        if (!$object instanceof AbstractModel) {
            return;
        }

        $table = $this->saveChecker->getTableName($object);
        if (!$table) {
            return;
        }

        $monitored = $this->config->getMonitoredTables();
        if (!isset($monitored[$table])) {
            return;
        }

        $fields = $monitored[$table];
        $findings = [];

        foreach ($fields as $field) {
            $content = $object->getData($field);
            if ($content === null || $content === '') {
                continue;
            }

            $idInfo = $this->getIdInfo($object, $table);
            $source = "model_save: {$table}";

            foreach ($this->saveChecker->checkContent($source, (string) $content, $idInfo) as $finding) {
                $findings[] = $finding;
            }
        }

        if (!empty($findings)) {
            $this->incidentLogger->logSaveIncident($findings);
            $message = "SecuritySave: Suspicious content detected on save\n" . implode("\n---\n", $findings);
            $this->logger->warning($message);
        }
    }

    private function getIdInfo(AbstractModel $object, string $table): ?string
    {
        $idFields = [
            'cms_block' => ['block_id', 'identifier'],
            'cms_page' => ['page_id', 'identifier'],
            'core_config_data' => ['config_id', 'path'],
        ];
        $ids = $idFields[$table] ?? ['id'];
        $parts = [];
        foreach ($ids as $f) {
            $v = $object->getData($f);
            if ($v !== null) {
                $parts[] = "{$f}={$v}";
            }
        }
        return $parts ? implode(', ', $parts) : null;
    }
}
