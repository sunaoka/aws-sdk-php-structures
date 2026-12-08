<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\DeleteBusinessPlanItem;

trait DeleteBusinessPlanItemTrait
{
    /**
     * @param DeleteBusinessPlanItemRequest $args
     * @return DeleteBusinessPlanItemResponse
     */
    public function deleteBusinessPlanItem(DeleteBusinessPlanItemRequest $args)
    {
        $result = parent::deleteBusinessPlanItem($args->toArray());
        return new DeleteBusinessPlanItemResponse($result->toArray());
    }
}
