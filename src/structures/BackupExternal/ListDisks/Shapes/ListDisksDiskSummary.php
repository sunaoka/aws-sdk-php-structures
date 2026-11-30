<?php

namespace Sunaoka\Aws\Structures\BackupExternal\ListDisks\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $DiskIdentifier
 * @property string $DevicePath
 * @property int $SizeInBytes
 * @property 'AVAILABLE'|'ASSOCIATED' $Status
 * @property \Aws\Api\DateTimeResult|null $AssociatedAt
 * @property 'DATA'|'METADATA'|null $DiskType
 */
class ListDisksDiskSummary extends Shape
{
    /**
     * @param array{
     *     DiskIdentifier: string,
     *     DevicePath: string,
     *     SizeInBytes: int,
     *     Status: 'AVAILABLE'|'ASSOCIATED',
     *     AssociatedAt?: \Aws\Api\DateTimeResult|null,
     *     DiskType?: 'DATA'|'METADATA'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
