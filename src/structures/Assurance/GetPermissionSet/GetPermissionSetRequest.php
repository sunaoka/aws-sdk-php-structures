<?php

namespace Sunaoka\Aws\Structures\Assurance\GetPermissionSet;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $permissionSetId
 */
class GetPermissionSetRequest extends Request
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
