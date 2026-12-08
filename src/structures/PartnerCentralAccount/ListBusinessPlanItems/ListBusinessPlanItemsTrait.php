<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanItems;

trait ListBusinessPlanItemsTrait
{
    /**
     * @param ListBusinessPlanItemsRequest $args
     * @return ListBusinessPlanItemsResponse
     */
    public function listBusinessPlanItems(ListBusinessPlanItemsRequest $args)
    {
        $result = parent::listBusinessPlanItems($args->toArray());
        return new ListBusinessPlanItemsResponse($result->toArray());
    }
}
