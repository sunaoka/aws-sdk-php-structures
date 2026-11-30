<?php

namespace Sunaoka\Aws\Structures\BackupExternal\StartResourceProviderSync;

trait StartResourceProviderSyncTrait
{
    /**
     * @param StartResourceProviderSyncRequest $args
     * @return StartResourceProviderSyncResponse
     */
    public function startResourceProviderSync(StartResourceProviderSyncRequest $args)
    {
        $result = parent::startResourceProviderSync($args->toArray());
        return new StartResourceProviderSyncResponse($result->toArray());
    }
}
