<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateNetworkConnector;

trait CreateNetworkConnectorTrait
{
    /**
     * @param CreateNetworkConnectorRequest $args
     * @return CreateNetworkConnectorResponse
     */
    public function createNetworkConnector(CreateNetworkConnectorRequest $args)
    {
        $result = parent::createNetworkConnector($args->toArray());
        return new CreateNetworkConnectorResponse($result->toArray());
    }
}
