<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityProviderOutboundSigners\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property WorkloadIdentityPrivateCa|null $X509
 * @property WorkloadIdentityJwtSignerConfiguration|null $Jwt
 */
class WorkloadIdentityOutboundSignerDetailConfiguration extends Shape
{
    /**
     * @param array{
     *     X509?: WorkloadIdentityPrivateCa|null,
     *     Jwt?: WorkloadIdentityJwtSignerConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
