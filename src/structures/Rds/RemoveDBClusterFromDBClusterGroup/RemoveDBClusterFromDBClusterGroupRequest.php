<?php

namespace Sunaoka\Aws\Structures\Rds\RemoveDBClusterFromDBClusterGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DBClusterGroupIdentifier
 * @property string $DBClusterIdentifier
 */
class RemoveDBClusterFromDBClusterGroupRequest extends Request
{
    /**
     * @param array{
     *     DBClusterGroupIdentifier: string,
     *     DBClusterIdentifier: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
