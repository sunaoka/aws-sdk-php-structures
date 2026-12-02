<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<WorkloadIdentityX509OutboundSignerDetail>|null $X509
 * @property list<WorkloadIdentityJwtOutboundSignerDetail>|null $Jwt
 * @property string|null $OidcIssuerUri
 * @property string|null $BundleEndpointUrl
 */
class WorkloadIdentityOutboundSigners extends Shape
{
    /**
     * @param array{
     *     X509?: list<WorkloadIdentityX509OutboundSignerDetail>|null,
     *     Jwt?: list<WorkloadIdentityJwtOutboundSignerDetail>|null,
     *     OidcIssuerUri?: string|null,
     *     BundleEndpointUrl?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
