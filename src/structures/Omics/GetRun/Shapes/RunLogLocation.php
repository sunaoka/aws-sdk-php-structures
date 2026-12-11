<?php

namespace Sunaoka\Aws\Structures\Omics\GetRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $engineLogStream
 * @property string|null $runLogStream
 * @property string|null $manifestLogStream
 */
class RunLogLocation extends Shape
{
    /**
     * @param array{
     *     engineLogStream?: string|null,
     *     runLogStream?: string|null,
     *     manifestLogStream?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
