<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CompleteExperimentRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'MODEL'|'TOOL_NAME'|'SYSTEM_INSTRUCTIONS' $name
 * @property int<1, max> $version
 * @property int<0, max> $distinct
 * @property string $valuesHash
 * @property list<TraceAttributeValue> $values
 */
class TraceAttributeStats extends Shape
{
    /**
     * @param array{
     *     name: 'MODEL'|'TOOL_NAME'|'SYSTEM_INSTRUCTIONS',
     *     version: int<1, max>,
     *     distinct: int<0, max>,
     *     valuesHash: string,
     *     values: list<TraceAttributeValue>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
