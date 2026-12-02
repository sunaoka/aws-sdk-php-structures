<?php

namespace Sunaoka\Aws\Structures\Context\CreateConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'HOURLY'|'DAILY'|'WEEKLY'|'MONTHLY'|null $frequency
 * @property string|null $cronExpression
 */
class SyncSchedule extends Shape
{
    /**
     * @param array{
     *     frequency?: 'HOURLY'|'DAILY'|'WEEKLY'|'MONTHLY'|null,
     *     cronExpression?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
