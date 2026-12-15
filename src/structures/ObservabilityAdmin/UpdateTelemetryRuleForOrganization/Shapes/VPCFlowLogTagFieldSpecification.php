<?php

namespace Sunaoka\Aws\Structures\ObservabilityAdmin\UpdateTelemetryRuleForOrganization\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'network-interface'|'instance'|'auto-scaling-group' $ResourceType
 * @property list<string> $TagKeys
 */
class VPCFlowLogTagFieldSpecification extends Shape
{
    /**
     * @param array{
     *     ResourceType: 'network-interface'|'instance'|'auto-scaling-group',
     *     TagKeys: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
