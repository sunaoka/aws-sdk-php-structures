<?php

namespace Sunaoka\Aws\Structures\AppMonetization\PutCustomCharges\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $chargeId
 * @property string $description
 * @property string $amount
 * @property string $currency
 * @property string|null $metricId
 * @property string|null $taxCode
 */
class CustomCharge extends Shape
{
    /**
     * @param array{
     *     chargeId: string,
     *     description: string,
     *     amount: string,
     *     currency: string,
     *     metricId?: string|null,
     *     taxCode?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
