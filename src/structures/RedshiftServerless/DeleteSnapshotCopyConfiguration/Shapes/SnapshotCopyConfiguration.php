<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\DeleteSnapshotCopyConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $snapshotCopyConfigurationId
 * @property string|null $snapshotCopyConfigurationArn
 * @property string|null $namespaceName
 * @property string|null $destinationRegion
 * @property int|null $snapshotRetentionPeriod
 * @property string|null $destinationKmsKeyId
 */
class SnapshotCopyConfiguration extends Shape
{
    /**
     * @param array{
     *     snapshotCopyConfigurationId?: string|null,
     *     snapshotCopyConfigurationArn?: string|null,
     *     namespaceName?: string|null,
     *     destinationRegion?: string|null,
     *     snapshotRetentionPeriod?: int|null,
     *     destinationKmsKeyId?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
