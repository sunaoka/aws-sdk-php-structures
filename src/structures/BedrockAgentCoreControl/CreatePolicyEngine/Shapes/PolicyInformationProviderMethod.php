<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\CreatePolicyEngine\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PolicyInformationProviderParameterType $inputType
 * @property list<PolicyInformationProviderParameterType> $argumentTypes
 * @property PolicyInformationProviderParameterType $outputType
 */
class PolicyInformationProviderMethod extends Shape
{
    /**
     * @param array{
     *     inputType: PolicyInformationProviderParameterType,
     *     argumentTypes: list<PolicyInformationProviderParameterType>,
     *     outputType: PolicyInformationProviderParameterType
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
