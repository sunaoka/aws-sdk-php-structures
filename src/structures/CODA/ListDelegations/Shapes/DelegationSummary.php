<?php

namespace Sunaoka\Aws\Structures\CODA\ListDelegations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $DelegationArn
 * @property string $PackageArn
 * @property string $TargetAccountId
 * @property 'REQUESTED'|'REJECTED'|'CANCELLED'|'ACCEPTED'|'REQUEST_EXPIRED'|'EXPIRED'|'REVOKED'|'SUSPENDED' $Status
 * @property \Aws\Api\DateTimeResult $ExpiresAt
 * @property \Aws\Api\DateTimeResult|null $AcceptedAt
 * @property \Aws\Api\DateTimeResult|null $RevokedAt
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 * @property 'PENDING_RENEWAL'|'RENEWED'|'RENEWAL_REJECTED'|'RENEWAL_REQUEST_EXPIRED'|null $RenewalStatus
 * @property string|null $Description
 * @property string|null $TargetName
 * @property array<string, string>|null $Tags
 */
class DelegationSummary extends Shape
{
    /**
     * @param array{
     *     DelegationArn: string,
     *     PackageArn: string,
     *     TargetAccountId: string,
     *     Status: 'REQUESTED'|'REJECTED'|'CANCELLED'|'ACCEPTED'|'REQUEST_EXPIRED'|'EXPIRED'|'REVOKED'|'SUSPENDED',
     *     ExpiresAt: \Aws\Api\DateTimeResult,
     *     AcceptedAt?: \Aws\Api\DateTimeResult|null,
     *     RevokedAt?: \Aws\Api\DateTimeResult|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     UpdatedAt: \Aws\Api\DateTimeResult,
     *     RenewalStatus?: 'PENDING_RENEWAL'|'RENEWED'|'RENEWAL_REJECTED'|'RENEWAL_REQUEST_EXPIRED'|null,
     *     Description?: string|null,
     *     TargetName?: string|null,
     *     Tags?: array<string, string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
