<?php

namespace Sunaoka\Aws\Structures\Iam\CreateWorkloadIdentityProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SigningAlgorithm
 * @property WorkloadIdentityJwtSignerConfiguration|null $Configuration
 * @property \Aws\Api\DateTimeResult|null $StartSigningTime
 */
class WorkloadIdentityJwtOutboundSignerDetail extends Shape
{
    /**
     * @param array{
     *     SigningAlgorithm?: string|null,
     *     Configuration?: WorkloadIdentityJwtSignerConfiguration|null,
     *     StartSigningTime?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
