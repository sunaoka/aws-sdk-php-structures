<?php

namespace Sunaoka\Aws\Structures\BackupExternal\ListResourceProviders\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'NON_COMPLIANT'|'UP_TO_DATE'|'UPGRADE_AVAILABLE'|null $AgentComplianceStatus
 * @property 'PENDING'|'RUNNING'|'COMPLETED'|'FAILED'|null $AgentUpgradeStatus
 * @property string|null $AgentUpgradeStatusMessage
 * @property string|null $AgentVersionCurrent
 * @property string|null $AgentVersionLatest
 * @property string $ApplianceArn
 * @property string $Arn
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $LastSyncStartedAt
 * @property \Aws\Api\DateTimeResult|null $LastSyncCompletedAt
 * @property string|null $Name
 * @property 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_SERVER'|'ORACLEDB_CLUSTER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER' $ProviderType
 * @property string|null $SecretConfigurationArn
 * @property 'DELETING'|'DELETION_FAILED'|'MIGRATING'|'MIGRATION_FAILED'|'SYNCING'|'SYNC_COMPLETED'|'SYNC_FAILED' $Status
 * @property string|null $StatusMessage
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class ResourceProviderListItem extends Shape
{
    /**
     * @param array{
     *     AgentComplianceStatus?: 'NON_COMPLIANT'|'UP_TO_DATE'|'UPGRADE_AVAILABLE'|null,
     *     AgentUpgradeStatus?: 'PENDING'|'RUNNING'|'COMPLETED'|'FAILED'|null,
     *     AgentUpgradeStatusMessage?: string|null,
     *     AgentVersionCurrent?: string|null,
     *     AgentVersionLatest?: string|null,
     *     ApplianceArn: string,
     *     Arn: string,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     LastSyncStartedAt?: \Aws\Api\DateTimeResult|null,
     *     LastSyncCompletedAt?: \Aws\Api\DateTimeResult|null,
     *     Name?: string|null,
     *     ProviderType: 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_SERVER'|'ORACLEDB_CLUSTER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER',
     *     SecretConfigurationArn?: string|null,
     *     Status: 'DELETING'|'DELETION_FAILED'|'MIGRATING'|'MIGRATION_FAILED'|'SYNCING'|'SYNC_COMPLETED'|'SYNC_FAILED',
     *     StatusMessage?: string|null,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
