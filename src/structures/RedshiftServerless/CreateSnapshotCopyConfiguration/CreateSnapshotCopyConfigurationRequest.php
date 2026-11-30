<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateSnapshotCopyConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $namespaceName
 * @property string $destinationRegion
 * @property int|null $snapshotRetentionPeriod
 * @property string|null $destinationKmsKeyId
 */
class CreateSnapshotCopyConfigurationRequest extends Request
{
    /**
     * @param array{
     *     namespaceName: string,
     *     destinationRegion: string,
     *     snapshotRetentionPeriod?: int|null,
     *     destinationKmsKeyId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
