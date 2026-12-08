<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\GetBusinessPlanItemSchema;

trait GetBusinessPlanItemSchemaTrait
{
    /**
     * @param GetBusinessPlanItemSchemaRequest $args
     * @return GetBusinessPlanItemSchemaResponse
     */
    public function getBusinessPlanItemSchema(GetBusinessPlanItemSchemaRequest $args)
    {
        $result = parent::getBusinessPlanItemSchema($args->toArray());
        return new GetBusinessPlanItemSchemaResponse($result->toArray());
    }
}
