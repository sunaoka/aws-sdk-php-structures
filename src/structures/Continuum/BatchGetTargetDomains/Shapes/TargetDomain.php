<?php

namespace Sunaoka\Aws\Structures\Continuum\BatchGetTargetDomains\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $targetDomainId
 * @property string $domainName
 * @property \Aws\Api\DateTimeResult|null $createdAt
 * @property \Aws\Api\DateTimeResult|null $verifiedAt
 * @property 'PENDING'|'VERIFIED'|'FAILED'|'UNREACHABLE'|null $verificationStatus
 * @property string|null $verificationStatusReason
 * @property TargetDomainVerificationDetails|null $verificationDetails
 */
class TargetDomain extends Shape
{
    /**
     * @param array{
     *     targetDomainId: string,
     *     domainName: string,
     *     createdAt?: \Aws\Api\DateTimeResult|null,
     *     verifiedAt?: \Aws\Api\DateTimeResult|null,
     *     verificationStatus?: 'PENDING'|'VERIFIED'|'FAILED'|'UNREACHABLE'|null,
     *     verificationStatusReason?: string|null,
     *     verificationDetails?: TargetDomainVerificationDetails|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
