<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Model;

use Genaker\SecuritySave\Model\Source\IncidentType;

class IncidentLogger
{
    public function __construct(
        private readonly IncidentLogFactory $incidentLogFactory
    ) {
    }

    public function log(string $type, string $details): void
    {
        $model = $this->incidentLogFactory->create();
        $model->setData(['type' => $type, 'details' => $details]);
        $model->save();
    }

    public function logSaveIncident(array $findings): void
    {
        $header = "Security Save — " . date('Y-m-d H:i:s');
        $details = $this->removeEmptyLines($header . "\n" . implode("\n---\n", $findings));
        $this->log(IncidentType::SAVE_CHECK, $details);
    }

    private function removeEmptyLines(string $s): string
    {
        $lines = explode("\n", $s);
        return implode("\n", array_filter($lines, fn($l) => trim($l) !== ''));
    }
}
