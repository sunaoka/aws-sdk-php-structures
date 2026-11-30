<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListAgenticConnectors;

trait ListAgenticConnectorsTrait
{
    /**
     * @param ListAgenticConnectorsRequest $args
     * @return ListAgenticConnectorsResponse
     */
    public function listAgenticConnectors(ListAgenticConnectorsRequest $args)
    {
        $result = parent::listAgenticConnectors($args->toArray());
        return new ListAgenticConnectorsResponse($result->toArray());
    }
}
