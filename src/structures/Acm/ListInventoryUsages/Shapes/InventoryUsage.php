<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryUsages\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $CertificateIdentifier
 * @property UsageTarget $Target
 * @property \Aws\Api\DateTimeResult $LastObservedAt
 * @property string|null $AccountId
 * @property string|null $Region
 * @property AgentUsageDetail|null $AgentReported
 */
class InventoryUsage extends Shape
{
    /**
     * @param array{
     *     CertificateIdentifier: string,
     *     Target: UsageTarget,
     *     LastObservedAt: \Aws\Api\DateTimeResult,
     *     AccountId?: string|null,
     *     Region?: string|null,
     *     AgentReported?: AgentUsageDetail|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
