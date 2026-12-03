<?php

namespace Sunaoka\Aws\Structures\Rds\MoveDataGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DataGroupIdentifier
 * @property 'prepare-move'|'execute-move'|'cancel-move' $MoveOperation
 * @property string|null $TargetDBClusterIdentifier
 */
class MoveDataGroupRequest extends Request
{
    /**
     * @param array{
     *     DataGroupIdentifier: string,
     *     MoveOperation: 'prepare-move'|'execute-move'|'cancel-move',
     *     TargetDBClusterIdentifier?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
