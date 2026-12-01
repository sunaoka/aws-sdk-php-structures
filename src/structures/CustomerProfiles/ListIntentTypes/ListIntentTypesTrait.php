<?php

namespace Sunaoka\Aws\Structures\CustomerProfiles\ListIntentTypes;

trait ListIntentTypesTrait
{
    /**
     * @param ListIntentTypesRequest $args
     * @return ListIntentTypesResponse
     */
    public function listIntentTypes(ListIntentTypesRequest $args)
    {
        $result = parent::listIntentTypes($args->toArray());
        return new ListIntentTypesResponse($result->toArray());
    }
}
