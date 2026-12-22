<?php

namespace Sunaoka\Aws\Structures\SecurityHub\DeleteProviderDeployment;

trait DeleteProviderDeploymentTrait
{
    /**
     * @param DeleteProviderDeploymentRequest $args
     * @return DeleteProviderDeploymentResponse
     */
    public function deleteProviderDeployment(DeleteProviderDeploymentRequest $args)
    {
        $result = parent::deleteProviderDeployment($args->toArray());
        return new DeleteProviderDeploymentResponse($result->toArray());
    }
}
