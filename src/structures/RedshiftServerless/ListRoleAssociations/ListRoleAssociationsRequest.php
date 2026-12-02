<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\ListRoleAssociations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $targetArn
 * @property string|null $roleType
 */
class ListRoleAssociationsRequest extends Request
{
    /**
     * @param array{
     *     targetArn: string,
     *     roleType?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
