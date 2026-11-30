<?php

namespace Sunaoka\Aws\Structures\BackupExternal\ListResourceProviders;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ApplianceArn
 * @property int<1, 100>|null $MaxResults
 * @property string|null $NextToken
 * @property 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_SERVER'|'ORACLEDB_CLUSTER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER'|null $ResourceProviderType
 */
class ListResourceProvidersRequest extends Request
{
    /**
     * @param array{
     *     ApplianceArn?: string|null,
     *     MaxResults?: int<1, 100>|null,
     *     NextToken?: string|null,
     *     ResourceProviderType?: 'MSSQL_SERVER'|'NAS_SHARE'|'ORACLEDB_SERVER'|'ORACLEDB_CLUSTER'|'SERVER_HOST'|'VMWARE_ESXI'|'VMWARE_VCENTER'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
