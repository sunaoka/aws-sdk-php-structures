<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterSnapshotDataGroups\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $DBClusterSnapshotIdentifier
 * @property string|null $DBClusterIdentifier
 * @property string|null $DataGroupName
 * @property string|null $DataGroupIdentifier
 * @property \Aws\Api\DateTimeResult|null $DBClusterSnapshotCreateTime
 * @property string|null $KmsKeyId
 * @property array<string, string>|null $AdditionalEncryptionContext
 * @property 'none'|'sse-kms'|'sse-rds'|null $StorageEncryptionType
 */
class DBClusterSnapshotDataGroup extends Shape
{
    /**
     * @param array{
     *     DBClusterSnapshotIdentifier?: string|null,
     *     DBClusterIdentifier?: string|null,
     *     DataGroupName?: string|null,
     *     DataGroupIdentifier?: string|null,
     *     DBClusterSnapshotCreateTime?: \Aws\Api\DateTimeResult|null,
     *     KmsKeyId?: string|null,
     *     AdditionalEncryptionContext?: array<string, string>|null,
     *     StorageEncryptionType?: 'none'|'sse-kms'|'sse-rds'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
