<?php

namespace Sunaoka\Aws\Structures\Glue\UpdateSystemTable;

trait UpdateSystemTableTrait
{
    /**
     * @param UpdateSystemTableRequest $args
     * @return UpdateSystemTableResponse
     */
    public function updateSystemTable(UpdateSystemTableRequest $args)
    {
        $result = parent::updateSystemTable($args->toArray());
        return new UpdateSystemTableResponse($result->toArray());
    }
}
