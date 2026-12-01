<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetEnvironmentsForNetworkConnector;

trait GetEnvironmentsForNetworkConnectorTrait
{
    /**
     * @param GetEnvironmentsForNetworkConnectorRequest $args
     * @return GetEnvironmentsForNetworkConnectorResponse
     */
    public function getEnvironmentsForNetworkConnector(GetEnvironmentsForNetworkConnectorRequest $args)
    {
        $result = parent::getEnvironmentsForNetworkConnector($args->toArray());
        return new GetEnvironmentsForNetworkConnectorResponse($result->toArray());
    }
}
