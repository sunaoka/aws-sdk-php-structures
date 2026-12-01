<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\StartAuthorizationFlow;

trait StartAuthorizationFlowTrait
{
    /**
     * @param StartAuthorizationFlowRequest $args
     * @return StartAuthorizationFlowResponse
     */
    public function startAuthorizationFlow(StartAuthorizationFlowRequest $args)
    {
        $result = parent::startAuthorizationFlow($args->toArray());
        return new StartAuthorizationFlowResponse($result->toArray());
    }
}
