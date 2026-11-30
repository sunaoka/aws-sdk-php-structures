<?php

namespace Sunaoka\Aws\Structures\MWAAServerless\GetWorkflow\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ACTIVE'|'EXPIRED'|null $Status
 * @property string|null $Reason
 * @property \Aws\Api\DateTimeResult|null $ExpiresAt
 */
class IdentityContextStatus extends Shape
{
    /**
     * @param array{
     *     Status?: 'ACTIVE'|'EXPIRED'|null,
     *     Reason?: string|null,
     *     ExpiresAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
