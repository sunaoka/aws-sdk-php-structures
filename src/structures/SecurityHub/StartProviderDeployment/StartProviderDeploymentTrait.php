<?php

namespace Sunaoka\Aws\Structures\SecurityHub\StartProviderDeployment;

trait StartProviderDeploymentTrait
{
    /**
     * @param StartProviderDeploymentRequest $args
     * @return StartProviderDeploymentResponse
     */
    public function startProviderDeployment(StartProviderDeploymentRequest $args)
    {
        $result = parent::startProviderDeployment($args->toArray());
        return new StartProviderDeploymentResponse($result->toArray());
    }
}
