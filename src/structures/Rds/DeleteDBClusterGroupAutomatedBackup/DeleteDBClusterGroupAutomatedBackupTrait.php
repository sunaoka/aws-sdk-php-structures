<?php

namespace Sunaoka\Aws\Structures\Rds\DeleteDBClusterGroupAutomatedBackup;

trait DeleteDBClusterGroupAutomatedBackupTrait
{
    /**
     * @param DeleteDBClusterGroupAutomatedBackupRequest $args
     * @return DeleteDBClusterGroupAutomatedBackupResponse
     */
    public function deleteDBClusterGroupAutomatedBackup(DeleteDBClusterGroupAutomatedBackupRequest $args)
    {
        $result = parent::deleteDBClusterGroupAutomatedBackup($args->toArray());
        return new DeleteDBClusterGroupAutomatedBackupResponse($result->toArray());
    }
}
