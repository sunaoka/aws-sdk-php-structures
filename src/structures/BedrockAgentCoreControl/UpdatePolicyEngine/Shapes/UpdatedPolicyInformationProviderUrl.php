<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdatePolicyEngine\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $optionalValue
 */
class UpdatedPolicyInformationProviderUrl extends Shape
{
    /**
     * @param array{optionalValue?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
