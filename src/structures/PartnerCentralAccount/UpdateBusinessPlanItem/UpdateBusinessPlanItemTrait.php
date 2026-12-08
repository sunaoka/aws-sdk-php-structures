<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\UpdateBusinessPlanItem;

trait UpdateBusinessPlanItemTrait
{
    /**
     * @param UpdateBusinessPlanItemRequest $args
     * @return UpdateBusinessPlanItemResponse
     */
    public function updateBusinessPlanItem(UpdateBusinessPlanItemRequest $args)
    {
        $result = parent::updateBusinessPlanItem($args->toArray());
        return new UpdateBusinessPlanItemResponse($result->toArray());
    }
}
