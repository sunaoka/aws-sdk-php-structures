<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityProviderOutboundSigner\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property WorkloadIdentityPrivateCa|null $X509
 */
class WorkloadIdentityOutboundSignerConfiguration extends Shape
{
    /**
     * @param array{X509?: WorkloadIdentityPrivateCa|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
