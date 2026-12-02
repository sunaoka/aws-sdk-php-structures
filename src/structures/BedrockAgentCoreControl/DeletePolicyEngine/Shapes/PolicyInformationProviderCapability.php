<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\DeletePolicyEngine\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<PolicyInformationProviderParameterType> $argumentTypes
 * @property PolicyInformationProviderParameterType $outputType
 * @property array<string, PolicyInformationProviderMethod>|null $availableMethods
 */
class PolicyInformationProviderCapability extends Shape
{
    /**
     * @param array{
     *     argumentTypes: list<PolicyInformationProviderParameterType>,
     *     outputType: PolicyInformationProviderParameterType,
     *     availableMethods?: array<string, PolicyInformationProviderMethod>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
