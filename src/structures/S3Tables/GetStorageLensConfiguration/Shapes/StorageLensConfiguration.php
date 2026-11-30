<?php

namespace Sunaoka\Aws\Structures\S3Tables\GetStorageLensConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property list<'ActivityMetrics'|'MaintenanceMetrics'|'StorageMetrics'> $advancedMetricsCategories
 * @property StorageLensScope|null $include
 * @property StorageLensScope|null $exclude
 * @property StorageLensDataExport|null $dataExport
 * @property bool $isEnabled
 * @property StorageLensAwsOrg|null $awsOrg
 * @property string|null $storageLensArn
 */
class StorageLensConfiguration extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     advancedMetricsCategories: list<'ActivityMetrics'|'MaintenanceMetrics'|'StorageMetrics'>,
     *     include?: StorageLensScope|null,
     *     exclude?: StorageLensScope|null,
     *     dataExport?: StorageLensDataExport|null,
     *     isEnabled: bool,
     *     awsOrg?: StorageLensAwsOrg|null,
     *     storageLensArn?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
