<?php

namespace Sunaoka\Aws\Structures\Rds\DeleteDBClusterGroupSnapshot;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DBClusterGroupSnapshotIdentifier
 */
class DeleteDBClusterGroupSnapshotRequest extends Request
{
    /**
     * @param array{DBClusterGroupSnapshotIdentifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
