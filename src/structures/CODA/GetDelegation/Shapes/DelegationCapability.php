<?php

namespace Sunaoka\Aws\Structures\CODA\GetDelegation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $CapabilityArn
 * @property string|null $CapabilityName
 * @property string|null $Description
 * @property 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY'|null $GrantType
 * @property string|null $RoleName
 * @property list<ParameterValue>|null $Parameters
 * @property list<string>|null $ManagedPolicyArns
 * @property string|null $PolicyDocument
 */
class DelegationCapability extends Shape
{
    /**
     * @param array{
     *     CapabilityArn: string,
     *     CapabilityName?: string|null,
     *     Description?: string|null,
     *     GrantType?: 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY'|null,
     *     RoleName?: string|null,
     *     Parameters?: list<ParameterValue>|null,
     *     ManagedPolicyArns?: list<string>|null,
     *     PolicyDocument?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
