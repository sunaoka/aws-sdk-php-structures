<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDeploymentsForApp;

trait ListDeploymentsForAppTrait
{
    /**
     * @param ListDeploymentsForAppRequest $args
     * @return ListDeploymentsForAppResponse
     */
    public function listDeploymentsForApp(ListDeploymentsForAppRequest $args)
    {
        $result = parent::listDeploymentsForApp($args->toArray());
        return new ListDeploymentsForAppResponse($result->toArray());
    }
}
