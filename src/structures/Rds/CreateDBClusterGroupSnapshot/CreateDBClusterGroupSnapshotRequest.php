<?php

namespace Sunaoka\Aws\Structures\Rds\CreateDBClusterGroupSnapshot;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DBClusterGroupIdentifier
 * @property string $DBClusterGroupSnapshotIdentifier
 * @property list<Shapes\Tag>|null $Tags
 */
class CreateDBClusterGroupSnapshotRequest extends Request
{
    /**
     * @param array{
     *     DBClusterGroupIdentifier: string,
     *     DBClusterGroupSnapshotIdentifier: string,
     *     Tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
