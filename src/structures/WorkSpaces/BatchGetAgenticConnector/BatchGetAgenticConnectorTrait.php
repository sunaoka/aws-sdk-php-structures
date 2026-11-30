<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgenticConnector;

trait BatchGetAgenticConnectorTrait
{
    /**
     * @param BatchGetAgenticConnectorRequest $args
     * @return BatchGetAgenticConnectorResponse
     */
    public function batchGetAgenticConnector(BatchGetAgenticConnectorRequest $args)
    {
        $result = parent::batchGetAgenticConnector($args->toArray());
        return new BatchGetAgenticConnectorResponse($result->toArray());
    }
}
