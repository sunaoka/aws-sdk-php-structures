<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListIntegrationTypes\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Key
 */
class IntegrationEnvironmentVariableDescriptor extends Shape
{
    /**
     * @param array{Key: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
