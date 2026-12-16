<?php

namespace Sunaoka\Aws\Structures\CODA\ListAccessGroups\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AccessGroupArn
 * @property string $Name
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 */
class AccessGroupSummary extends Shape
{
    /**
     * @param array{
     *     AccessGroupArn: string,
     *     Name: string,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
