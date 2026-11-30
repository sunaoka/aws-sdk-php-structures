<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryInsights\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'EXPIRY_WINDOW'|'ISSUANCE_TYPE'|'REGION'|'IN_USE'|'KEY_ALGORITHM'|'HIGHEST_FINDING_SEVERITY' $Aggregate
 * @property 'COMPLETE'|'FAILED' $Status
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 * @property list<InventoryAggregateGroup>|null $Groups
 * @property int|null $OtherCount
 * @property list<InventoryCertificateTypeGroup>|null $CertificateTypeGroups
 */
class InventoryAggregateResult extends Shape
{
    /**
     * @param array{
     *     Aggregate: 'EXPIRY_WINDOW'|'ISSUANCE_TYPE'|'REGION'|'IN_USE'|'KEY_ALGORITHM'|'HIGHEST_FINDING_SEVERITY',
     *     Status: 'COMPLETE'|'FAILED',
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null,
     *     Groups?: list<InventoryAggregateGroup>|null,
     *     OtherCount?: int|null,
     *     CertificateTypeGroups?: list<InventoryCertificateTypeGroup>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
