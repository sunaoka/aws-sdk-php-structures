<?php

namespace Sunaoka\Aws\Structures\Rds\DescribeDBClusterGroupAutomatedBackupMembers\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $DBClusterIdentifier
 * @property string|null $DBClusterResourceId
 * @property string|null $KmsKeyId
 * @property 'none'|'sse-kms'|'sse-rds'|null $StorageEncryptionType
 * @property bool|null $EnableIAMDatabaseAuthentication
 * @property string|null $EngineVersion
 * @property MembershipInterval|null $MembershipInterval
 */
class DBClusterGroupAutomatedBackupMember extends Shape
{
    /**
     * @param array{
     *     DBClusterIdentifier?: string|null,
     *     DBClusterResourceId?: string|null,
     *     KmsKeyId?: string|null,
     *     StorageEncryptionType?: 'none'|'sse-kms'|'sse-rds'|null,
     *     EnableIAMDatabaseAuthentication?: bool|null,
     *     EngineVersion?: string|null,
     *     MembershipInterval?: MembershipInterval|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
