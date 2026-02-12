<?php
declare(strict_types=1);

namespace Genaker\SecuritySave\Ui\Component\Listing\Column;

use Magento\Ui\Component\Listing\Columns\Column;

class Details extends Column
{
    public function prepareDataSource(array $dataSource): array
    {
        if (isset($dataSource['data']['items'])) {
            $fieldName = $this->getData('name');
            foreach ($dataSource['data']['items'] as &$item) {
                $value = $item[$fieldName] ?? '';
                if ($value !== '') {
                    $item[$fieldName] = nl2br(htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8'));
                }
            }
        }
        return $dataSource;
    }
}
