<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryUsages\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AgentDiscoveryDetail|null $Discovery
 * @property AgentAutomationDetail|null $Automation
 */
class AgentUsageDetail extends Shape
{
    /**
     * @param array{
     *     Discovery?: AgentDiscoveryDetail|null,
     *     Automation?: AgentAutomationDetail|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
