<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanAssociations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Catalog
 * @property string $PlanId
 * @property string $PlanItemId
 * @property string $AssociationResourceArn
 * @property \Aws\Api\DateTimeResult $AssociatedAt
 */
class AssociationSummary extends Shape
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanId: string,
     *     PlanItemId: string,
     *     AssociationResourceArn: string,
     *     AssociatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
