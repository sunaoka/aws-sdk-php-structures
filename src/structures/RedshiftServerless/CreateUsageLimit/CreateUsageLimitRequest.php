<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateUsageLimit;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $resourceArn
 * @property 'serverless-compute'|'cross-region-datasharing' $usageType
 * @property int $amount
 * @property 'daily'|'weekly'|'monthly'|null $period
 * @property 'log'|'emit-metric'|'deactivate'|null $breachAction
 */
class CreateUsageLimitRequest extends Request
{
    /**
     * @param array{
     *     resourceArn: string,
     *     usageType: 'serverless-compute'|'cross-region-datasharing',
     *     amount: int,
     *     period?: 'daily'|'weekly'|'monthly'|null,
     *     breachAction?: 'log'|'emit-metric'|'deactivate'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
