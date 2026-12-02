<?php

namespace Sunaoka\Aws\Structures\Iam\ListWorkloadIdentityProviderOutboundSigners\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'X509'|'JWT' $SignerType
 * @property WorkloadIdentityOutboundSignerDetailConfiguration|null $Configuration
 * @property 'IN_TRANSITION'|'ACTIVE'|'VALIDATING'|'INACTIVE'|null $Status
 * @property string|null $SigningAlgorithm
 * @property \Aws\Api\DateTimeResult $StartSigningTime
 * @property \Aws\Api\DateTimeResult|null $EndSigningTime
 * @property \Aws\Api\DateTimeResult|null $DiscoveryExpirationTime
 */
class WorkloadIdentityOutboundSignerSummary extends Shape
{
    /**
     * @param array{
     *     SignerType: 'X509'|'JWT',
     *     Configuration?: WorkloadIdentityOutboundSignerDetailConfiguration|null,
     *     Status?: 'IN_TRANSITION'|'ACTIVE'|'VALIDATING'|'INACTIVE'|null,
     *     SigningAlgorithm?: string|null,
     *     StartSigningTime: \Aws\Api\DateTimeResult,
     *     EndSigningTime?: \Aws\Api\DateTimeResult|null,
     *     DiscoveryExpirationTime?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
