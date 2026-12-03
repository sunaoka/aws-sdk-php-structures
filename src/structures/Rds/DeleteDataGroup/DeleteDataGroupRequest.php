<?php

namespace Sunaoka\Aws\Structures\Rds\DeleteDataGroup;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $DataGroupIdentifier
 */
class DeleteDataGroupRequest extends Request
{
    /**
     * @param array{DataGroupIdentifier: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
