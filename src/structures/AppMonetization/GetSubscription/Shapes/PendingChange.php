<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetSubscription\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $planId
 * @property string|null $planName
 * @property \Aws\Api\DateTimeResult $effectiveAt
 */
class PendingChange extends Shape
{
    /**
     * @param array{
     *     planId?: string|null,
     *     planName?: string|null,
     *     effectiveAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
