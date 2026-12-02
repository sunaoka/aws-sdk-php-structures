<?php

namespace Sunaoka\Aws\Structures\Context\CancelTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, max>|null $numberOfDocumentsAnalyzed
 * @property int<0, max>|null $numberOfChangeSetsCreated
 * @property int<0, max>|null $numberOfChangeSetsAutoApproved
 */
class TaskStatistics extends Shape
{
    /**
     * @param array{
     *     numberOfDocumentsAnalyzed?: int<0, max>|null,
     *     numberOfChangeSetsCreated?: int<0, max>|null,
     *     numberOfChangeSetsAutoApproved?: int<0, max>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
