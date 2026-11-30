<?php

namespace Sunaoka\Aws\Structures\AppMonetization\ListThirdPartyCosts\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $appId
 * @property string $costId
 * @property string $label
 * @property string $amount
 * @property 'MONTHLY' $frequency
 * @property 'USD' $currency
 * @property string|null $description
 * @property string|null $effectiveFrom
 * @property string|null $effectiveTo
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class ThirdPartyCostItem extends Shape
{
    /**
     * @param array{
     *     appId: string,
     *     costId: string,
     *     label: string,
     *     amount: string,
     *     frequency: 'MONTHLY',
     *     currency: 'USD',
     *     description?: string|null,
     *     effectiveFrom?: string|null,
     *     effectiveTo?: string|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
