<?php

namespace Sunaoka\Aws\Structures\Startups\GetSpendSummary\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ACCESS_DENIED'|'DATA_UNAVAILABLE'|'INTERNAL_ERROR'|'THROTTLED' $code
 * @property string $message
 */
class SpendSummaryError extends Shape
{
    /**
     * @param array{
     *     code: 'ACCESS_DENIED'|'DATA_UNAVAILABLE'|'INTERNAL_ERROR'|'THROTTLED',
     *     message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
