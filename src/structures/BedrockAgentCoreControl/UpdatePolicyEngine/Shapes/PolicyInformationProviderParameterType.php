<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\UpdatePolicyEngine\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'string'|'integer'|'long'|'bool'|'decimal'|'set'|'record' $parameterType
 * @property PolicyInformationProviderParameterType|null $items
 * @property array<string, PolicyInformationProviderParameterType>|null $fields
 * @property list<string>|null $required
 */
class PolicyInformationProviderParameterType extends Shape
{
    /**
     * @param array{
     *     parameterType: 'string'|'integer'|'long'|'bool'|'decimal'|'set'|'record',
     *     items?: PolicyInformationProviderParameterType|null,
     *     fields?: array<string, PolicyInformationProviderParameterType>|null,
     *     required?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
