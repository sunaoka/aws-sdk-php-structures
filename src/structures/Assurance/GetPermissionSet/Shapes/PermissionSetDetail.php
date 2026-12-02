<?php

namespace Sunaoka\Aws\Structures\Assurance\GetPermissionSet\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $permissionSetId
 * @property string $name
 * @property string|null $description
 * @property list<string> $permissions
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class PermissionSetDetail extends Shape
{
    /**
     * @param array{
     *     permissionSetId: string,
     *     name: string,
     *     description?: string|null,
     *     permissions: list<string>,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
