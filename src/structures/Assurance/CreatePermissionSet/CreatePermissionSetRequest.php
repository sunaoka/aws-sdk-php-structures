<?php

namespace Sunaoka\Aws\Structures\Assurance\CreatePermissionSet;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $name
 * @property string|null $description
 * @property list<string> $permissions
 */
class CreatePermissionSetRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     name: string,
     *     description?: string|null,
     *     permissions: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
