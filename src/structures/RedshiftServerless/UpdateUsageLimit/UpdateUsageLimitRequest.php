<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateUsageLimit;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $usageLimitId
 * @property int|null $amount
 * @property 'log'|'emit-metric'|'deactivate'|null $breachAction
 */
class UpdateUsageLimitRequest extends Request
{
    /**
     * @param array{
     *     usageLimitId: string,
     *     amount?: int|null,
     *     breachAction?: 'log'|'emit-metric'|'deactivate'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
