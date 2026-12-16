<?php

namespace Sunaoka\Aws\Structures\CODA\CreateCapability\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $CapabilityArn
 * @property 'SERVICE_PROVIDER'|'AWS_MANAGED' $OwnerType
 * @property string $Name
 * @property string|null $Description
 * @property 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY' $Type
 * @property string|null $DefaultRoleName
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 * @property list<string>|null $ManagedPolicyArns
 * @property string|null $PolicyDocument
 * @property list<CapabilityParameterDefinition>|null $ParameterDefinitions
 * @property array<string, string>|null $Tags
 */
class CapabilityDetail extends Shape
{
    /**
     * @param array{
     *     CapabilityArn: string,
     *     OwnerType: 'SERVICE_PROVIDER'|'AWS_MANAGED',
     *     Name: string,
     *     Description?: string|null,
     *     Type: 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY',
     *     DefaultRoleName?: string|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult,
     *     ManagedPolicyArns?: list<string>|null,
     *     PolicyDocument?: string|null,
     *     ParameterDefinitions?: list<CapabilityParameterDefinition>|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
