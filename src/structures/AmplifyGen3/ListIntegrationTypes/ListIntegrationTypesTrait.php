<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListIntegrationTypes;

trait ListIntegrationTypesTrait
{
    /**
     * @param ListIntegrationTypesRequest $args
     * @return ListIntegrationTypesResponse
     */
    public function listIntegrationTypes(ListIntegrationTypesRequest $args)
    {
        $result = parent::listIntegrationTypes($args->toArray());
        return new ListIntegrationTypesResponse($result->toArray());
    }
}
