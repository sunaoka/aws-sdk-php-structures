<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateNetworkConnector;

trait UpdateNetworkConnectorTrait
{
    /**
     * @param UpdateNetworkConnectorRequest $args
     * @return UpdateNetworkConnectorResponse
     */
    public function updateNetworkConnector(UpdateNetworkConnectorRequest $args)
    {
        $result = parent::updateNetworkConnector($args->toArray());
        return new UpdateNetworkConnectorResponse($result->toArray());
    }
}
