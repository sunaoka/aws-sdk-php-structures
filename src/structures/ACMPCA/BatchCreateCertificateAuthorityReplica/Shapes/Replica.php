<?php

namespace Sunaoka\Aws\Structures\ACMPCA\BatchCreateCertificateAuthorityReplica\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Arn
 * @property string|null $Region
 * @property 'CREATING'|'PENDING_CERTIFICATE'|'ACTIVE'|'DELETED'|'DISABLED'|'EXPIRED'|'FAILED'|null $Status
 * @property 'REQUEST_TIMED_OUT'|'UNSUPPORTED_ALGORITHM'|'OTHER'|null $FailureReason
 */
class Replica extends Shape
{
    /**
     * @param array{
     *     Arn?: string|null,
     *     Region?: string|null,
     *     Status?: 'CREATING'|'PENDING_CERTIFICATE'|'ACTIVE'|'DELETED'|'DISABLED'|'EXPIRED'|'FAILED'|null,
     *     FailureReason?: 'REQUEST_TIMED_OUT'|'UNSUPPORTED_ALGORITHM'|'OTHER'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
