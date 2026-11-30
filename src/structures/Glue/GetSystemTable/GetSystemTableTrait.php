<?php

namespace Sunaoka\Aws\Structures\Glue\GetSystemTable;

trait GetSystemTableTrait
{
    /**
     * @param GetSystemTableRequest $args
     * @return GetSystemTableResponse
     */
    public function getSystemTable(GetSystemTableRequest $args)
    {
        $result = parent::getSystemTable($args->toArray());
        return new GetSystemTableResponse($result->toArray());
    }
}
