<?php

namespace Sunaoka\Aws\Structures\Rds\ResyncIntegration;

trait ResyncIntegrationTrait
{
    /**
     * @param ResyncIntegrationRequest $args
     * @return ResyncIntegrationResponse
     */
    public function resyncIntegration(ResyncIntegrationRequest $args)
    {
        $result = parent::resyncIntegration($args->toArray());
        return new ResyncIntegrationResponse($result->toArray());
    }
}
