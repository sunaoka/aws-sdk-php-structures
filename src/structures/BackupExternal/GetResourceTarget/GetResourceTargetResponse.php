<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceTarget;

use Sunaoka\Aws\Structures\Response;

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
 * @property Shapes\ResourceTargetConfiguration|null $TargetConfiguration
 * @property 'PROVIDER'|'TARGET' $TargetConfigurationSource
 * @property Shapes\ResourceTargetMetadata|null $TargetMetadata
 * @property 'MSSQL_DATABASE'|'NAS_FILESYSTEM'|'ORACLEDB_DATABASE'|'SERVER_FILESYSTEM'|'VMWARE_VM' $TargetType
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class GetResourceTargetResponse extends Response
{
}
