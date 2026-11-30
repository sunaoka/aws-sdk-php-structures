<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateResourceProvider;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 * @property string|null $ClientToken
 * @property string|null $Name
 * @property Shapes\ResourceProviderConfiguration $ProviderConfiguration
 * @property 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_SERVER'|'ORACLEDB_CLUSTER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER' $ProviderType
 * @property string|null $SecretConfigurationArn
 * @property array<string, string>|null $Tags
 * @property Shapes\ResourceTargetConfigurations $TargetConfiguration
 * @property array<string, string>|null $TargetTagsOnCreate
 * @property list<string>|null $TargetTagKeysToSync
 * @property int<0, max>|null $AutoDeleteNotFoundTargetsAfterDays
 */
class CreateResourceProviderRequest extends Request
{
    /**
     * @param array{
     *     ApplianceArn: string,
     *     ClientToken?: string|null,
     *     Name?: string|null,
     *     ProviderConfiguration: Shapes\ResourceProviderConfiguration,
     *     ProviderType: 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_SERVER'|'ORACLEDB_CLUSTER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER',
     *     SecretConfigurationArn?: string|null,
     *     Tags?: array<string, string>|null,
     *     TargetConfiguration: Shapes\ResourceTargetConfigurations,
     *     TargetTagsOnCreate?: array<string, string>|null,
     *     TargetTagKeysToSync?: list<string>|null,
     *     AutoDeleteNotFoundTargetsAfterDays?: int<0, max>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
