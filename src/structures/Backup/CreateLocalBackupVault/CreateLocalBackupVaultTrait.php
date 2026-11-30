<?php

namespace Sunaoka\Aws\Structures\Backup\CreateLocalBackupVault;

trait CreateLocalBackupVaultTrait
{
    /**
     * @param CreateLocalBackupVaultRequest $args
     * @return CreateLocalBackupVaultResponse
     */
    public function createLocalBackupVault(CreateLocalBackupVaultRequest $args)
    {
        $result = parent::createLocalBackupVault($args->toArray());
        return new CreateLocalBackupVaultResponse($result->toArray());
    }
}
