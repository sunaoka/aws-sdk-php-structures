<?php

namespace Sunaoka\Aws\Structures\NetworkManager\ListSseConnects;

trait ListSseConnectsTrait
{
    /**
     * @param ListSseConnectsRequest $args
     * @return ListSseConnectsResponse
     */
    public function listSseConnects(ListSseConnectsRequest $args)
    {
        $result = parent::listSseConnects($args->toArray());
        return new ListSseConnectsResponse($result->toArray());
    }
}
