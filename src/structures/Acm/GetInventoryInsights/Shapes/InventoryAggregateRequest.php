<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryInsights\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property InventoryExpiryWindowOptions|null $ExpiryWindow
 * @property InventoryIssuanceTypeOptions|null $IssuanceType
 * @property InventoryRegionOptions|null $Region
 * @property InventoryInUseOptions|null $InUse
 * @property InventoryKeyAlgorithmOptions|null $KeyAlgorithm
 * @property InventoryHighestFindingSeverityOptions|null $HighestFindingSeverity
 */
class InventoryAggregateRequest extends Shape
{
    /**
     * @param array{
     *     ExpiryWindow?: InventoryExpiryWindowOptions|null,
     *     IssuanceType?: InventoryIssuanceTypeOptions|null,
     *     Region?: InventoryRegionOptions|null,
     *     InUse?: InventoryInUseOptions|null,
     *     KeyAlgorithm?: InventoryKeyAlgorithmOptions|null,
     *     HighestFindingSeverity?: InventoryHighestFindingSeverityOptions|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
