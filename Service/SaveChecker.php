<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Service;

use Genaker\SecuritySave\Model\Config;

class SaveChecker
{
    private const MAX_PREVIEW = 200;

    public function __construct(
        private readonly Config $config
    ) {
    }

    /**
     * Check content against patterns. Skips whitelisted patterns. Returns findings.
     * @return string[]
     */
    public function checkContent(string $source, string $content, ?string $idInfo = null): array
    {
        $findings = [];
        $patterns = $this->config->getPatterns();
        $whitelist = $this->config->getWhitelistedPatterns();

        foreach ($patterns as $pattern) {
            if (in_array($pattern['name'], $whitelist, true)) {
                continue;
            }
            if (preg_match($pattern['regex'], $content) === 1) {
                $preview = mb_substr($content, 0, self::MAX_PREVIEW);
                if (mb_strlen($content) > self::MAX_PREVIEW) {
                    $preview .= '...';
                }
                $preview = str_replace(["\r", "\n"], ' ', $preview);
                $finding = $source;
                if ($idInfo) {
                    $finding .= " — {$idInfo}";
                }
                $finding .= "\nPattern: {$pattern['name']}\nData: {$preview}";
                $findings[] = $finding;
            }
        }

        return $findings;
    }

    /**
     * Get logical table name from model resource (e.g. cms_block, core_config_data).
     */
    public function getTableName(object $model): ?string
    {
        $resource = $model->getResource();
        if (!$resource) {
            return null;
        }
        return $resource->getMainTable() ?: null;
    }
}
