<?php

namespace Sunaoka\Aws\Structures\SecurityHub\ListProviderDeployments;

trait ListProviderDeploymentsTrait
{
    /**
     * @param ListProviderDeploymentsRequest $args
     * @return ListProviderDeploymentsResponse
     */
    public function listProviderDeployments(ListProviderDeploymentsRequest $args)
    {
        $result = parent::listProviderDeployments($args->toArray());
        return new ListProviderDeploymentsResponse($result->toArray());
    }
}
