<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property WorkloadIdentityPrivateCa|null $Configuration
 * @property 'IN_TRANSITION'|'ACTIVE'|'VALIDATING'|'INACTIVE'|null $Status
 * @property \Aws\Api\DateTimeResult|null $StartSigningTime
 * @property \Aws\Api\DateTimeResult|null $EndSigningTime
 * @property \Aws\Api\DateTimeResult|null $DiscoveryExpirationTime
 */
class WorkloadIdentityX509OutboundSignerDetail extends Shape
{
    /**
     * @param array{
     *     Configuration?: WorkloadIdentityPrivateCa|null,
     *     Status?: 'IN_TRANSITION'|'ACTIVE'|'VALIDATING'|'INACTIVE'|null,
     *     StartSigningTime?: \Aws\Api\DateTimeResult|null,
     *     EndSigningTime?: \Aws\Api\DateTimeResult|null,
     *     DiscoveryExpirationTime?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
