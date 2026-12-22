<?php

namespace Sunaoka\Aws\Structures\SecurityHub\GetProviderDeployment;

trait GetProviderDeploymentTrait
{
    /**
     * @param GetProviderDeploymentRequest $args
     * @return GetProviderDeploymentResponse
     */
    public function getProviderDeployment(GetProviderDeploymentRequest $args)
    {
        $result = parent::getProviderDeployment($args->toArray());
        return new GetProviderDeploymentResponse($result->toArray());
    }
}
