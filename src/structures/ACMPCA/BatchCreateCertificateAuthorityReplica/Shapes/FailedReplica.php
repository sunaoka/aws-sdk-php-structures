<?php

namespace Sunaoka\Aws\Structures\ACMPCA\BatchCreateCertificateAuthorityReplica\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Region
 * @property 'REQUEST_TIMED_OUT'|'LIMIT_EXCEEDED'|'INVALID_TAG'|'CONFLICT'|'REQUEST_IN_PROGRESS'|'OTHER' $FailureReason
 * @property string $Message
 */
class FailedReplica extends Shape
{
    /**
     * @param array{
     *     Region: string,
     *     FailureReason: 'REQUEST_TIMED_OUT'|'LIMIT_EXCEEDED'|'INVALID_TAG'|'CONFLICT'|'REQUEST_IN_PROGRESS'|'OTHER',
     *     Message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
