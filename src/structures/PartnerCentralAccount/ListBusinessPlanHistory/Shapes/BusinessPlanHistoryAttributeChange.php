<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanHistory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AttributeName
 * @property BusinessPlanHistoryAttributeValue|null $OldValue
 * @property BusinessPlanHistoryAttributeValue|null $NewValue
 */
class BusinessPlanHistoryAttributeChange extends Shape
{
    /**
     * @param array{
     *     AttributeName: string,
     *     OldValue?: BusinessPlanHistoryAttributeValue|null,
     *     NewValue?: BusinessPlanHistoryAttributeValue|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
