<?php

namespace Sunaoka\Aws\Structures\NetworkManager\CreateSseConnect;

trait CreateSseConnectTrait
{
    /**
     * @param CreateSseConnectRequest $args
     * @return CreateSseConnectResponse
     */
    public function createSseConnect(CreateSseConnectRequest $args)
    {
        $result = parent::createSseConnect($args->toArray());
        return new CreateSseConnectResponse($result->toArray());
    }
}
