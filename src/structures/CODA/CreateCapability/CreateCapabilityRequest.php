<?php

namespace Sunaoka\Aws\Structures\CODA\CreateCapability;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $Name
 * @property 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY' $Type
 * @property string|null $Description
 * @property string|null $DefaultRoleName
 * @property list<string>|null $ManagedPolicyArns
 * @property string|null $PolicyDocument
 * @property list<Shapes\CapabilityParameterDefinition>|null $ParameterDefinitions
 * @property array<string, string>|null $Tags
 */
class CreateCapabilityRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     Name: string,
     *     Type: 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY',
     *     Description?: string|null,
     *     DefaultRoleName?: string|null,
     *     ManagedPolicyArns?: list<string>|null,
     *     PolicyDocument?: string|null,
     *     ParameterDefinitions?: list<Shapes\CapabilityParameterDefinition>|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
