<?php

namespace Sunaoka\Aws\Structures\BackupExternal\StartResourceProviderMigration;

trait StartResourceProviderMigrationTrait
{
    /**
     * @param StartResourceProviderMigrationRequest $args
     * @return StartResourceProviderMigrationResponse
     */
    public function startResourceProviderMigration(StartResourceProviderMigrationRequest $args)
    {
        $result = parent::startResourceProviderMigration($args->toArray());
        return new StartResourceProviderMigrationResponse($result->toArray());
    }
}
