<?php

namespace Sunaoka\Aws\Structures\BackupExternal\AssociateDisk;

trait AssociateDiskTrait
{
    /**
     * @param AssociateDiskRequest $args
     * @return AssociateDiskResponse
     */
    public function associateDisk(AssociateDiskRequest $args)
    {
        $result = parent::associateDisk($args->toArray());
        return new AssociateDiskResponse($result->toArray());
    }
}
