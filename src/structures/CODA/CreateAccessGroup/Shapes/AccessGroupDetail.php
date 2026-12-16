<?php

namespace Sunaoka\Aws\Structures\CODA\CreateAccessGroup\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AccessGroupArn
 * @property string $Name
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 * @property string|null $Description
 * @property array<string, string>|null $Tags
 */
class AccessGroupDetail extends Shape
{
    /**
     * @param array{
     *     AccessGroupArn: string,
     *     Name: string,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult,
     *     Description?: string|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
