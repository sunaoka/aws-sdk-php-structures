<?php

namespace Sunaoka\Aws\Structures\Rds\DeleteDBClusterGroupAutomatedBackup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DBClusterGroupResourceId
 */
class DeleteDBClusterGroupAutomatedBackupRequest extends Request
{
    /**
     * @param array{DBClusterGroupResourceId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
