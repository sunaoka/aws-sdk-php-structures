<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppSubscriptionSummary\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $key
 * @property int<0, max> $count
 */
class SubscriptionGroup extends Shape
{
    /**
     * @param array{
     *     key: string,
     *     count: int<0, max>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
