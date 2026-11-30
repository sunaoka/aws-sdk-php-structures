<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateWorkgroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $workgroupName
 * @property string $namespaceName
 * @property int|null $baseCapacity
 * @property bool|null $enhancedVpcRouting
 * @property list<Shapes\ConfigParameter>|null $configParameters
 * @property list<string>|null $securityGroupIds
 * @property list<string>|null $subnetIds
 * @property bool|null $publiclyAccessible
 * @property list<Shapes\Tag>|null $tags
 * @property int|null $port
 * @property int|null $maxCapacity
 * @property Shapes\PerformanceTarget|null $pricePerformanceTarget
 * @property string|null $ipAddressType
 * @property string|null $trackName
 * @property bool|null $extraComputeForAutomaticOptimization
 */
class CreateWorkgroupRequest extends Request
{
    /**
     * @param array{
     *     workgroupName: string,
     *     namespaceName: string,
     *     baseCapacity?: int|null,
     *     enhancedVpcRouting?: bool|null,
     *     configParameters?: list<Shapes\ConfigParameter>|null,
     *     securityGroupIds?: list<string>|null,
     *     subnetIds?: list<string>|null,
     *     publiclyAccessible?: bool|null,
     *     tags?: list<Shapes\Tag>|null,
     *     port?: int|null,
     *     maxCapacity?: int|null,
     *     pricePerformanceTarget?: Shapes\PerformanceTarget|null,
     *     ipAddressType?: string|null,
     *     trackName?: string|null,
     *     extraComputeForAutomaticOptimization?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
