<?php

namespace Sunaoka\Aws\Structures\CODA\ListCapabilityGrants\Shapes;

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
 */
class CapabilityGrantSummary extends Shape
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
     *     UpdatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
