<?php

namespace Sunaoka\Aws\Structures\BackupExternal\ListResourceTargets\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Arn
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property string|null $ExternalIdentifier
 * @property string|null $ExternalName
 * @property \Aws\Api\DateTimeResult|null $LastSyncedAt
 * @property string|null $Name
 * @property string $ProviderArn
 * @property 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_SERVER'|'ORACLEDB_CLUSTER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER' $ProviderType
 * @property 'AVAILABLE'|'UNAVAILABLE'|'NOT_FOUND'|'DELETING'|'MIGRATING' $Status
 * @property string|null $StatusMessage
 * @property 'MSSQL_DATABASE'|'NAS_FILESYSTEM'|'ORACLEDB_DATABASE'|'SERVER_FILESYSTEM'|'VMWARE_VM' $TargetType
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class ResourceTargetListItem extends Shape
{
    /**
     * @param array{
     *     Arn: string,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     ExternalIdentifier?: string|null,
     *     ExternalName?: string|null,
     *     LastSyncedAt?: \Aws\Api\DateTimeResult|null,
     *     Name?: string|null,
     *     ProviderArn: string,
     *     ProviderType: 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_SERVER'|'ORACLEDB_CLUSTER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER',
     *     Status: 'AVAILABLE'|'UNAVAILABLE'|'NOT_FOUND'|'DELETING'|'MIGRATING',
     *     StatusMessage?: string|null,
     *     TargetType: 'MSSQL_DATABASE'|'NAS_FILESYSTEM'|'ORACLEDB_DATABASE'|'SERVER_FILESYSTEM'|'VMWARE_VM',
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
