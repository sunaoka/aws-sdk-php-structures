<?php

namespace Sunaoka\Aws\Structures\NetworkManager\UpdateSseConnect;

trait UpdateSseConnectTrait
{
    /**
     * @param UpdateSseConnectRequest $args
     * @return UpdateSseConnectResponse
     */
    public function updateSseConnect(UpdateSseConnectRequest $args)
    {
        $result = parent::updateSseConnect($args->toArray());
        return new UpdateSseConnectResponse($result->toArray());
    }
}
