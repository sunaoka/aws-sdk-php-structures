<?php

namespace Sunaoka\Aws\Structures\BackupExternal\CreateAppliance;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceName
 * @property 'EC2'|'VMWARE' $EnvironmentType
 * @property string $ApplianceIamRoleArn
 * @property int $NodeFaultTolerance
 * @property Shapes\ApplianceNetworkConfigurationForCreate $NetworkConfiguration
 * @property string|null $ClientToken
 * @property array<string, string>|null $Tags
 */
class CreateApplianceRequest extends Request
{
    /**
     * @param array{
     *     ApplianceName: string,
     *     EnvironmentType: 'EC2'|'VMWARE',
     *     ApplianceIamRoleArn: string,
     *     NodeFaultTolerance: int,
     *     NetworkConfiguration: Shapes\ApplianceNetworkConfigurationForCreate,
     *     ClientToken?: string|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
