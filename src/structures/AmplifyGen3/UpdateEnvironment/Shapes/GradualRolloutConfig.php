<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PresetConfig|null $PresetConfig
 */
class GradualRolloutConfig extends Shape
{
    /**
     * @param array{PresetConfig?: PresetConfig|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
