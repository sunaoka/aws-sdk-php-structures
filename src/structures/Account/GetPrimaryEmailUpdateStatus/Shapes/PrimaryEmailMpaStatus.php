<?php

namespace Sunaoka\Aws\Structures\Account\GetPrimaryEmailUpdateStatus\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SessionArn
 * @property 'PENDING_APPROVAL'|'APPROVED'|'CANCELLED'|'FAILED'|null $Status
 */
class PrimaryEmailMpaStatus extends Shape
{
    /**
     * @param array{
     *     SessionArn?: string|null,
     *     Status?: 'PENDING_APPROVAL'|'APPROVED'|'CANCELLED'|'FAILED'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
