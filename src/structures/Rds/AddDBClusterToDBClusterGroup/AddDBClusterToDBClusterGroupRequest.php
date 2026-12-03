<?php

namespace Sunaoka\Aws\Structures\Rds\AddDBClusterToDBClusterGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DBClusterGroupIdentifier
 * @property string $DBClusterIdentifier
 * @property int<1, 10>|null $DBClusterGroupUpgradeWave
 */
class AddDBClusterToDBClusterGroupRequest extends Request
{
    /**
     * @param array{
     *     DBClusterGroupIdentifier: string,
     *     DBClusterIdentifier: string,
     *     DBClusterGroupUpgradeWave?: int<1, 10>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
