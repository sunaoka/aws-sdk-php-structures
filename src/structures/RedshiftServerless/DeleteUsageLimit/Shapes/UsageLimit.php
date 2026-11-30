<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\DeleteUsageLimit\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $usageLimitId
 * @property string|null $usageLimitArn
 * @property string|null $resourceArn
 * @property 'serverless-compute'|'cross-region-datasharing'|null $usageType
 * @property int|null $amount
 * @property 'daily'|'weekly'|'monthly'|null $period
 * @property 'log'|'emit-metric'|'deactivate'|null $breachAction
 */
class UsageLimit extends Shape
{
    /**
     * @param array{
     *     usageLimitId?: string|null,
     *     usageLimitArn?: string|null,
     *     resourceArn?: string|null,
     *     usageType?: 'serverless-compute'|'cross-region-datasharing'|null,
     *     amount?: int|null,
     *     period?: 'daily'|'weekly'|'monthly'|null,
     *     breachAction?: 'log'|'emit-metric'|'deactivate'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
