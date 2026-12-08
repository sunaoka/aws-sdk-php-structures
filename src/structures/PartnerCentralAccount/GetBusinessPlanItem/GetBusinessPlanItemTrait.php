<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlanItem;

trait GetBusinessPlanItemTrait
{
    /**
     * @param GetBusinessPlanItemRequest $args
     * @return GetBusinessPlanItemResponse
     */
    public function getBusinessPlanItem(GetBusinessPlanItemRequest $args)
    {
        $result = parent::getBusinessPlanItem($args->toArray());
        return new GetBusinessPlanItemResponse($result->toArray());
    }
}
