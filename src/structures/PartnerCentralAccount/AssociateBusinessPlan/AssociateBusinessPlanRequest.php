<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\AssociateBusinessPlan;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 * @property string $PlanItemId
 * @property string $AssociationResourceIdentifier
 */
class AssociateBusinessPlanRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanIdentifier: string,
     *     PlanItemId: string,
     *     AssociationResourceIdentifier: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
