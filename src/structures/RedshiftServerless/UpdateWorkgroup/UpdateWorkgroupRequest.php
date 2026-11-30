<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateWorkgroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $workgroupName
 * @property int|null $baseCapacity
 * @property bool|null $enhancedVpcRouting
 * @property list<Shapes\ConfigParameter>|null $configParameters
 * @property bool|null $publiclyAccessible
 * @property list<string>|null $subnetIds
 * @property list<string>|null $securityGroupIds
 * @property int|null $port
 * @property int|null $maxCapacity
 * @property string|null $ipAddressType
 * @property Shapes\PerformanceTarget|null $pricePerformanceTarget
 * @property string|null $trackName
 * @property bool|null $extraComputeForAutomaticOptimization
 */
class UpdateWorkgroupRequest extends Request
{
    /**
     * @param array{
     *     workgroupName: string,
     *     baseCapacity?: int|null,
     *     enhancedVpcRouting?: bool|null,
     *     configParameters?: list<Shapes\ConfigParameter>|null,
     *     publiclyAccessible?: bool|null,
     *     subnetIds?: list<string>|null,
     *     securityGroupIds?: list<string>|null,
     *     port?: int|null,
     *     maxCapacity?: int|null,
     *     ipAddressType?: string|null,
     *     pricePerformanceTarget?: Shapes\PerformanceTarget|null,
     *     trackName?: string|null,
     *     extraComputeForAutomaticOptimization?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
