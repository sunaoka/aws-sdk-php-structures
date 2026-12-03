<?php

namespace Sunaoka\Aws\Structures\NetworkManager\StartCoreNetworkPolicyDryRun;

trait StartCoreNetworkPolicyDryRunTrait
{
    /**
     * @param StartCoreNetworkPolicyDryRunRequest $args
     * @return StartCoreNetworkPolicyDryRunResponse
     */
    public function startCoreNetworkPolicyDryRun(StartCoreNetworkPolicyDryRunRequest $args)
    {
        $result = parent::startCoreNetworkPolicyDryRun($args->toArray());
        return new StartCoreNetworkPolicyDryRunResponse($result->toArray());
    }
}
