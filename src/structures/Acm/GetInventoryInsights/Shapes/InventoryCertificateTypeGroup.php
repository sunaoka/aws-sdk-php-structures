<?php

namespace Sunaoka\Aws\Structures\Acm\GetInventoryInsights\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'PUBLIC_TLS'|'PRIVATE_TLS'|'ACME'|'IMPORTED'|'OTHER' $CertificateType
 * @property int $CertificateCount
 * @property list<InventoryAggregateGroup> $Groups
 */
class InventoryCertificateTypeGroup extends Shape
{
    /**
     * @param array{
     *     CertificateType: 'PUBLIC_TLS'|'PRIVATE_TLS'|'ACME'|'IMPORTED'|'OTHER',
     *     CertificateCount: int,
     *     Groups: list<InventoryAggregateGroup>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
