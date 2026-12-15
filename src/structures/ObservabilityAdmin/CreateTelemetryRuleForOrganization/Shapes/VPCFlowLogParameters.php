<?php

namespace Sunaoka\Aws\Structures\ObservabilityAdmin\CreateTelemetryRuleForOrganization\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $LogFormat
 * @property string|null $TrafficType
 * @property int|null $MaxAggregationInterval
 * @property list<VPCFlowLogTagFieldSpecification>|null $TagFieldSpecifications
 */
class VPCFlowLogParameters extends Shape
{
    /**
     * @param array{
     *     LogFormat?: string|null,
     *     TrafficType?: string|null,
     *     MaxAggregationInterval?: int|null,
     *     TagFieldSpecifications?: list<VPCFlowLogTagFieldSpecification>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
