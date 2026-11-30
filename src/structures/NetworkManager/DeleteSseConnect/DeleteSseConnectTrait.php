<?php

namespace Sunaoka\Aws\Structures\NetworkManager\DeleteSseConnect;

trait DeleteSseConnectTrait
{
    /**
     * @param DeleteSseConnectRequest $args
     * @return DeleteSseConnectResponse
     */
    public function deleteSseConnect(DeleteSseConnectRequest $args)
    {
        $result = parent::deleteSseConnect($args->toArray());
        return new DeleteSseConnectResponse($result->toArray());
    }
}
