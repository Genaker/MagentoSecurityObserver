<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Store\Model\ScopeInterface;

class Config
{
    private const XML_PATH_PATTERN_WHITELIST = 'genaker_securitysave/general/pattern_whitelist';
    private const XML_PATH_PATTERNS = 'genaker_securitysave/general/patterns';

    /**
     * @param array<int, array{name: string, regex: string}> $patterns Di-injected base patterns (keyed by name for merge)
     */
    public function __construct(
        private readonly ScopeConfigInterface $scopeConfig,
        private readonly array $patterns = []
    ) {
    }

    /** @return string[] Pattern names to ignore */
    public function getWhitelistedPatterns(): array
    {
        $v = $this->scopeConfig->getValue(self::XML_PATH_PATTERN_WHITELIST, ScopeInterface::SCOPE_STORE)
            ?: $this->scopeConfig->getValue(self::XML_PATH_PATTERN_WHITELIST, ScopeConfigInterface::SCOPE_TYPE_DEFAULT);
        if (!$v) {
            return [];
        }
        return array_filter(array_map('trim', preg_split('/[\s,]+/', $v)));
    }

    /**
     * Merge di-injected patterns with config (config overrides di by name).
     * @return array{name: string, regex: string}[]
     */
    public function getPatterns(): array
    {
        $diPatterns = $this->normalizePatterns($this->patterns);
        $configJson = $this->scopeConfig->getValue(self::XML_PATH_PATTERNS, ScopeInterface::SCOPE_STORE)
            ?: $this->scopeConfig->getValue(self::XML_PATH_PATTERNS, ScopeConfigInterface::SCOPE_TYPE_DEFAULT);

        if (!empty($configJson)) {
            $decoded = json_decode($configJson, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $configPatterns = $this->normalizePatterns($decoded);
                $merged = $diPatterns;
                foreach ($configPatterns as $p) {
                    $merged[$p['name']] = $p;
                }
                return array_values($merged);
            }
        }

        return array_values($diPatterns);
    }

    /**
     * @param array $raw
     * @return array<string, array{name: string, regex: string}>
     */
    private function normalizePatterns(array $raw): array
    {
        $result = [];
        foreach ($raw as $item) {
            if (!is_array($item) || empty($item['name']) || empty($item['regex'])) {
                continue;
            }
            $result[(string) $item['name']] = ['name' => (string) $item['name'], 'regex' => (string) $item['regex']];
        }
        return $result;
    }

    /** @return array<string, string[]> */
    public function getMonitoredTables(): array
    {
        return [
            'cms_block' => ['content'],
            'cms_page' => ['content', 'title'],
            'core_config_data' => ['value'],
        ];
    }
}
