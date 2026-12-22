<?php

namespace Sunaoka\Aws\Structures\SecurityHub\UpdateProviderDeployment;

trait UpdateProviderDeploymentTrait
{
    /**
     * @param UpdateProviderDeploymentRequest $args
     * @return UpdateProviderDeploymentResponse
     */
    public function updateProviderDeployment(UpdateProviderDeploymentRequest $args)
    {
        $result = parent::updateProviderDeployment($args->toArray());
        return new UpdateProviderDeploymentResponse($result->toArray());
    }
}
