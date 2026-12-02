<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdatePolicyEngine\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property UpdatePolicyInformationProviderConfiguration|null $providerConfiguration
 */
class UpdatedPolicyInformationProviderConfiguration extends Shape
{
    /**
     * @param array{providerConfiguration?: UpdatePolicyInformationProviderConfiguration|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
