<?php

namespace Sunaoka\Aws\Structures\NetworkManager\ListCoreNetworkDryRunRoutes;

trait ListCoreNetworkDryRunRoutesTrait
{
    /**
     * @param ListCoreNetworkDryRunRoutesRequest $args
     * @return ListCoreNetworkDryRunRoutesResponse
     */
    public function listCoreNetworkDryRunRoutes(ListCoreNetworkDryRunRoutesRequest $args)
    {
        $result = parent::listCoreNetworkDryRunRoutes($args->toArray());
        return new ListCoreNetworkDryRunRoutesResponse($result->toArray());
    }
}
