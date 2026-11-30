<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED' $Status
 * @property 'ENABLING'|'ENABLED'|'DISABLING'|'DISABLED'|'FAILED' $ProvisioningStatus
 * @property ProvisioningStatusReason|null $ProvisioningStatusReason
 */
class LifecycleManagementConfiguration extends Shape
{
    /**
     * @param array{
     *     Status: 'ENABLED'|'DISABLED',
     *     ProvisioningStatus: 'ENABLING'|'ENABLED'|'DISABLING'|'DISABLED'|'FAILED',
     *     ProvisioningStatusReason?: ProvisioningStatusReason|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
