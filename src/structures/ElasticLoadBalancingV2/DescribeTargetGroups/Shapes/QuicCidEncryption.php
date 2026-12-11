<?php

namespace Sunaoka\Aws\Structures\ElasticLoadBalancingV2\DescribeTargetGroups\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $SecretArn
 * @property 'active'|'impaired'|null $SecretStatus
 * @property 'Secret.AccessDenied'|'Secret.Deleted'|null $Reason
 */
class QuicCidEncryption extends Shape
{
    /**
     * @param array{
     *     SecretArn?: string|null,
     *     SecretStatus?: 'active'|'impaired'|null,
     *     Reason?: 'Secret.AccessDenied'|'Secret.Deleted'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
