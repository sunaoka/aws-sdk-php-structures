<?php

namespace Sunaoka\Aws\Structures\Acm\PutInventoryConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\RegionalScope $RegionalScope
 * @property Shapes\AccountScope $AccountScope
 * @property int<90, 365>|null $DataRetentionDays
 * @property 'ENABLED'|'DISABLED' $Status
 * @property Shapes\LifecycleManagement|null $LifecycleManagement
 * @property Shapes\InventoryExpiryNotification|null $ExpiryNotification
 * @property 'ESSENTIALS'|'PRO'|null $InventoryTier
 */
class PutInventoryConfigurationRequest extends Request
{
    /**
     * @param array{
     *     RegionalScope: Shapes\RegionalScope,
     *     AccountScope: Shapes\AccountScope,
     *     DataRetentionDays?: int<90, 365>|null,
     *     Status: 'ENABLED'|'DISABLED',
     *     LifecycleManagement?: Shapes\LifecycleManagement|null,
     *     ExpiryNotification?: Shapes\InventoryExpiryNotification|null,
     *     InventoryTier?: 'ESSENTIALS'|'PRO'|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
