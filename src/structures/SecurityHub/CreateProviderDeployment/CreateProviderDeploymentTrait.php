<?php

namespace Sunaoka\Aws\Structures\SecurityHub\CreateProviderDeployment;

trait CreateProviderDeploymentTrait
{
    /**
     * @param CreateProviderDeploymentRequest $args
     * @return CreateProviderDeploymentResponse
     */
    public function createProviderDeployment(CreateProviderDeploymentRequest $args)
    {
        $result = parent::createProviderDeployment($args->toArray());
        return new CreateProviderDeploymentResponse($result->toArray());
    }
}
