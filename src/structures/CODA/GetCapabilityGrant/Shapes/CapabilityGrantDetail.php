<?php

namespace Sunaoka\Aws\Structures\CODA\GetCapabilityGrant\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $CapabilityGrantArn
 * @property string $DelegationArn
 * @property string $CapabilityArn
 * @property string $LinkedAccountArn
 * @property 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY' $Type
 * @property 'ACTIVE'|'FAILED'|'INACTIVE'|'REVOKED'|'SUSPENDED' $Status
 * @property \Aws\Api\DateTimeResult $ExpiresAt
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 * @property string|null $RoleArn
 * @property list<ParameterValue>|null $Parameters
 * @property array<string, string>|null $Tags
 */
class CapabilityGrantDetail extends Shape
{
    /**
     * @param array{
     *     CapabilityGrantArn: string,
     *     DelegationArn: string,
     *     CapabilityArn: string,
     *     LinkedAccountArn: string,
     *     Type: 'DELEGATION_AND_ACCESS'|'DELEGATION_ONLY',
     *     Status: 'ACTIVE'|'FAILED'|'INACTIVE'|'REVOKED'|'SUSPENDED',
     *     ExpiresAt: \Aws\Api\DateTimeResult,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult,
     *     RoleArn?: string|null,
     *     Parameters?: list<ParameterValue>|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
