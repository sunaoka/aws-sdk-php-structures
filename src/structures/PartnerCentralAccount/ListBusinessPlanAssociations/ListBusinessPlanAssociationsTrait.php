<?php

namespace Sunaoka\Aws\Structures\PartnerCentralAccount\ListBusinessPlanAssociations;

trait ListBusinessPlanAssociationsTrait
{
    /**
     * @param ListBusinessPlanAssociationsRequest $args
     * @return ListBusinessPlanAssociationsResponse
     */
    public function listBusinessPlanAssociations(ListBusinessPlanAssociationsRequest $args)
    {
        $result = parent::listBusinessPlanAssociations($args->toArray());
        return new ListBusinessPlanAssociationsResponse($result->toArray());
    }
}
