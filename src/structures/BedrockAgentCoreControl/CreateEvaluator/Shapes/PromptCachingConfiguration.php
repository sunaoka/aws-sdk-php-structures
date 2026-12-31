<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\CreateEvaluator\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'MODEL_DEFAULT'|'SERVICE_MANAGED'|'DISABLED' $mode
 */
class PromptCachingConfiguration extends Shape
{
    /**
     * @param array{mode: 'MODEL_DEFAULT'|'SERVICE_MANAGED'|'DISABLED'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
