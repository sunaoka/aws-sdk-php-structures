<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\DeleteBusinessPlanItem;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $Catalog
 * @property string $PlanIdentifier
 * @property string $PlanItemId
 */
class DeleteBusinessPlanItemRequest extends Request
{
    /**
     * @param array{
     *     Catalog: string,
     *     PlanIdentifier: string,
     *     PlanItemId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
