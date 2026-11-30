<?php

namespace Sunaoka\Aws\Structures\NetworkManager\GetSseConnect;

trait GetSseConnectTrait
{
    /**
     * @param GetSseConnectRequest $args
     * @return GetSseConnectResponse
     */
    public function getSseConnect(GetSseConnectRequest $args)
    {
        $result = parent::getSseConnect($args->toArray());
        return new GetSseConnectResponse($result->toArray());
    }
}
