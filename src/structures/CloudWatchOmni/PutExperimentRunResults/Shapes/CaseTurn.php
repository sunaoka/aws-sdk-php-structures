<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $traceId
 * @property string|null $input
 * @property string|null $output
 * @property list<'input'|'output'>|null $truncated
 */
class CaseTurn extends Shape
{
    /**
     * @param array{
     *     traceId?: string|null,
     *     input?: string|null,
     *     output?: string|null,
     *     truncated?: list<'input'|'output'>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
