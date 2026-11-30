<?php

namespace Sunaoka\Aws\Structures\BackupExternal\ListDisks;

trait ListDisksTrait
{
    /**
     * @param ListDisksRequest $args
     * @return ListDisksResponse
     */
    public function listDisks(ListDisksRequest $args)
    {
        $result = parent::listDisks($args->toArray());
        return new ListDisksResponse($result->toArray());
    }
}
