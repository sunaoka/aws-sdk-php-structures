<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetResourceProvider;

use Sunaoka\Aws\Structures\Response;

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
 * @property Shapes\ResourceProviderConfiguration $ProviderConfiguration
 * @property Shapes\ResourceProviderMetadata|null $ProviderMetadata
 * @property 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_SERVER'|'ORACLEDB_CLUSTER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER' $ProviderType
 * @property string|null $SecretConfigurationArn
 * @property 'DELETING'|'DELETION_FAILED'|'MIGRATING'|'MIGRATION_FAILED'|'SYNCING'|'SYNC_COMPLETED'|'SYNC_FAILED' $Status
 * @property string|null $StatusMessage
 * @property Shapes\ResourceTargetConfigurations $TargetConfiguration
 * @property array<string, string>|null $TargetTagsOnCreate
 * @property list<string>|null $TargetTagKeysToSync
 * @property int|null $AutoDeleteNotFoundTargetsAfterDays
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 */
class GetResourceProviderResponse extends Response
{
}
