<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdatePermissionSet;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $permissionSetId
 * @property string|null $name
 * @property string|null $description
 * @property list<string>|null $permissions
 */
class UpdatePermissionSetRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     permissionSetId: string,
     *     name?: string|null,
     *     description?: string|null,
     *     permissions?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
