<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CompleteExperimentRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $value
 * @property int<1, max> $cases
 */
class TraceAttributeValue extends Shape
{
    /**
     * @param array{
     *     value: string,
     *     cases: int<1, max>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
