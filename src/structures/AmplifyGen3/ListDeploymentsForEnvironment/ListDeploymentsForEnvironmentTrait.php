<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDeploymentsForEnvironment;

trait ListDeploymentsForEnvironmentTrait
{
    /**
     * @param ListDeploymentsForEnvironmentRequest $args
     * @return ListDeploymentsForEnvironmentResponse
     */
    public function listDeploymentsForEnvironment(ListDeploymentsForEnvironmentRequest $args)
    {
        $result = parent::listDeploymentsForEnvironment($args->toArray());
        return new ListDeploymentsForEnvironmentResponse($result->toArray());
    }
}
