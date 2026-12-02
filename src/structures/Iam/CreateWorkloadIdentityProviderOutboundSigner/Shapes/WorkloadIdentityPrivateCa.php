<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityProviderOutboundSigner\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $CertificateAuthorityId
 * @property string $AccountId
 */
class WorkloadIdentityPrivateCa extends Shape
{
    /**
     * @param array{
     *     CertificateAuthorityId: string,
     *     AccountId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
