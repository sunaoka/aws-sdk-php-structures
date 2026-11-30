<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property RegionalScope $RegionalScope
 * @property AccountScope $AccountScope
 * @property int $DataRetentionDays
 * @property 'ENABLED'|'DISABLED' $Status
 * @property 'ENABLING'|'ENABLED'|'DISABLING'|'DISABLED'|'FAILED' $ProvisioningStatus
 * @property ProvisioningStatusReason|null $ProvisioningStatusReason
 * @property string $HomeRegion
 * @property LifecycleManagementConfiguration $LifecycleManagement
 * @property InventoryExpiryNotification $ExpiryNotification
 * @property InventoryNotificationDeliveryStatus|null $LastDeliveryStatus
 * @property InventoryTierConfiguration|null $InventoryTierConfiguration
 */
class InventoryConfiguration extends Shape
{
    /**
     * @param array{
     *     RegionalScope: RegionalScope,
     *     AccountScope: AccountScope,
     *     DataRetentionDays: int,
     *     Status: 'ENABLED'|'DISABLED',
     *     ProvisioningStatus: 'ENABLING'|'ENABLED'|'DISABLING'|'DISABLED'|'FAILED',
     *     ProvisioningStatusReason?: ProvisioningStatusReason|null,
     *     HomeRegion: string,
     *     LifecycleManagement: LifecycleManagementConfiguration,
     *     ExpiryNotification: InventoryExpiryNotification,
     *     LastDeliveryStatus?: InventoryNotificationDeliveryStatus|null,
     *     InventoryTierConfiguration?: InventoryTierConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
