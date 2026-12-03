<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterGroupSnapshots\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $DBClusterIdentifier
 * @property string|null $DBClusterResourceId
 * @property string|null $KmsKeyId
 * @property string|null $EngineVersion
 * @property 'none'|'sse-kms'|'sse-rds'|null $StorageEncryptionType
 */
class DBClusterGroupMemberSnapshot extends Shape
{
    /**
     * @param array{
     *     DBClusterIdentifier?: string|null,
     *     DBClusterResourceId?: string|null,
     *     KmsKeyId?: string|null,
     *     EngineVersion?: string|null,
     *     StorageEncryptionType?: 'none'|'sse-kms'|'sse-rds'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
