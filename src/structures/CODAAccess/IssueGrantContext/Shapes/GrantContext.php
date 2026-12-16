<?php

namespace Sunaoka\Aws\Structures\CODAAccess\IssueGrantContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $RoleArn
 * @property ProvidedContext $ProvidedContext
 * @property \Aws\Api\DateTimeResult $ExpiresAt
 * @property string $RequestId
 */
class GrantContext extends Shape
{
    /**
     * @param array{
     *     RoleArn: string,
     *     ProvidedContext: ProvidedContext,
     *     ExpiresAt: \Aws\Api\DateTimeResult,
     *     RequestId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
