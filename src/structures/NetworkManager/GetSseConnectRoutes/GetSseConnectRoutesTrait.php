<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetSseConnectRoutes;

trait GetSseConnectRoutesTrait
{
    /**
     * @param GetSseConnectRoutesRequest $args
     * @return GetSseConnectRoutesResponse
     */
    public function getSseConnectRoutes(GetSseConnectRoutesRequest $args)
    {
        $result = parent::getSseConnectRoutes($args->toArray());
        return new GetSseConnectRoutesResponse($result->toArray());
    }
}
