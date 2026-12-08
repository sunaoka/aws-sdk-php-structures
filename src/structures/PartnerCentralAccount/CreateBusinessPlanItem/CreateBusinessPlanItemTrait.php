<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\CreateBusinessPlanItem;

trait CreateBusinessPlanItemTrait
{
    /**
     * @param CreateBusinessPlanItemRequest $args
     * @return CreateBusinessPlanItemResponse
     */
    public function createBusinessPlanItem(CreateBusinessPlanItemRequest $args)
    {
        $result = parent::createBusinessPlanItem($args->toArray());
        return new CreateBusinessPlanItemResponse($result->toArray());
    }
}
