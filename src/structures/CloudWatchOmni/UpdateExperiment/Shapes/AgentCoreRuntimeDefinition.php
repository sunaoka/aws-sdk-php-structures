<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateExperiment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $runtimeArn
 */
class AgentCoreRuntimeDefinition extends Shape
{
    /**
     * @param array{runtimeArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
