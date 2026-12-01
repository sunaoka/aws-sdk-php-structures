<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\CreateAgentRuntime\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ARM64'|'X86_64' $architecture
 */
class CpuConfiguration extends Shape
{
    /**
     * @param array{architecture: 'ARM64'|'X86_64'} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
