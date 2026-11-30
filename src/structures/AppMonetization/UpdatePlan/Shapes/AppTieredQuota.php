<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdatePlan\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, max> $includedQuantity
 * @property TieredPrice $tieredPrice
 * @property int<0, max>|null $maxQuantity
 */
class AppTieredQuota extends Shape
{
    /**
     * @param array{
     *     includedQuantity: int<0, max>,
     *     tieredPrice: TieredPrice,
     *     maxQuantity?: int<0, max>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
