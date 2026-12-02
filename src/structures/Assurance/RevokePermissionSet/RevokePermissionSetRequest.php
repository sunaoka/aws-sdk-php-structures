<?php

namespace Sunaoka\Aws\Structures\Assurance\RevokePermissionSet;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $assignmentId
 */
class RevokePermissionSetRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     assignmentId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
