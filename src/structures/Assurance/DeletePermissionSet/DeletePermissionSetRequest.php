<?php

namespace Sunaoka\Aws\Structures\Assurance\DeletePermissionSet;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $permissionSetId
 */
class DeletePermissionSetRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     permissionSetId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
