<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetPlanRecommendation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $currencyCode
 * @property string $amount
 */
class PublishedPrice extends Shape
{
    /**
     * @param array{
     *     currencyCode: string,
     *     amount: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
