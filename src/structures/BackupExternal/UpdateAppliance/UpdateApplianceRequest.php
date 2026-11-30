<?php

namespace Sunaoka\Aws\Structures\BackupExternal\UpdateAppliance;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ApplianceArn
 * @property string|null $ApplianceName
 * @property string|null $ApplianceIamRoleArn
 * @property int|null $NodeFaultTolerance
 * @property Shapes\ApplianceNetworkConfigurationForUpdate|null $NetworkConfiguration
 * @property 'RUNNING'|'PAUSED'|null $ApplianceOperationMode
 */
class UpdateApplianceRequest extends Request
{
    /**
     * @param array{
     *     ApplianceArn: string,
     *     ApplianceName?: string|null,
     *     ApplianceIamRoleArn?: string|null,
     *     NodeFaultTolerance?: int|null,
     *     NetworkConfiguration?: Shapes\ApplianceNetworkConfigurationForUpdate|null,
     *     ApplianceOperationMode?: 'RUNNING'|'PAUSED'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
