<?php

namespace Sunaoka\Aws\Structures\CODA\CreateDelegationRenewal\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $DelegationArn
 * @property string $PackageArn
 * @property string $TargetAccountId
 * @property 'REQUESTED'|'REJECTED'|'CANCELLED'|'ACCEPTED'|'REQUEST_EXPIRED'|'EXPIRED'|'REVOKED'|'SUSPENDED' $Status
 * @property string|null $StatusReason
 * @property string|null $Description
 * @property \Aws\Api\DateTimeResult $ExpiresAt
 * @property \Aws\Api\DateTimeResult|null $AcceptedAt
 * @property \Aws\Api\DateTimeResult|null $RevokedAt
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 * @property 'PENDING_RENEWAL'|'RENEWED'|'RENEWAL_REJECTED'|'RENEWAL_REQUEST_EXPIRED'|null $RenewalStatus
 * @property \Aws\Api\DateTimeResult|null $ProposedExpiresAt
 * @property string|null $DefaultAccessGroupArn
 * @property DelegationTarget $Target
 * @property string|null $TargetName
 * @property string|null $Message
 * @property array<string, string>|null $Tags
 * @property array<string, string>|null $RoleTags
 * @property list<'POLICY_AND_SCOPE_REVIEWED'>|null $AcceptanceAcknowledgments
 */
class DelegationDetail extends Shape
{
    /**
     * @param array{
     *     DelegationArn: string,
     *     PackageArn: string,
     *     TargetAccountId: string,
     *     Status: 'REQUESTED'|'REJECTED'|'CANCELLED'|'ACCEPTED'|'REQUEST_EXPIRED'|'EXPIRED'|'REVOKED'|'SUSPENDED',
     *     StatusReason?: string|null,
     *     Description?: string|null,
     *     ExpiresAt: \Aws\Api\DateTimeResult,
     *     AcceptedAt?: \Aws\Api\DateTimeResult|null,
     *     RevokedAt?: \Aws\Api\DateTimeResult|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult,
     *     RenewalStatus?: 'PENDING_RENEWAL'|'RENEWED'|'RENEWAL_REJECTED'|'RENEWAL_REQUEST_EXPIRED'|null,
     *     ProposedExpiresAt?: \Aws\Api\DateTimeResult|null,
     *     DefaultAccessGroupArn?: string|null,
     *     Target: DelegationTarget,
     *     TargetName?: string|null,
     *     Message?: string|null,
     *     Tags?: array<string, string>|null,
     *     RoleTags?: array<string, string>|null,
     *     AcceptanceAcknowledgments?: list<'POLICY_AND_SCOPE_REVIEWED'>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
