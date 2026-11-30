<?php

namespace Sunaoka\Aws\Structures\Acm\SearchInventory\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Identifier
 * @property 'X509_CERTIFICATE' $MaterialType
 * @property ValidityWindow $Validity
 * @property InventoryCertificateIdentity $Identity
 * @property int $UsageCount
 * @property FindingCounts|null $FindingCounts
 * @property InventoryX509Details|null $X509Details
 * @property 'CRITICAL'|'HIGH'|'MEDIUM'|'LOW'|'INFORMATIONAL'|'HEALTHY'|'NOT_APPLICABLE'|'NOT_EVALUATED'|null $HighestFindingSeverity
 * @property int<0, max>|null $RelatedResourceCount
 */
class InventoryCertificate extends Shape
{
    /**
     * @param array{
     *     Identifier: string,
     *     MaterialType: 'X509_CERTIFICATE',
     *     Validity: ValidityWindow,
     *     Identity: InventoryCertificateIdentity,
     *     UsageCount: int,
     *     FindingCounts?: FindingCounts|null,
     *     X509Details?: InventoryX509Details|null,
     *     HighestFindingSeverity?: 'CRITICAL'|'HIGH'|'MEDIUM'|'LOW'|'INFORMATIONAL'|'HEALTHY'|'NOT_APPLICABLE'|'NOT_EVALUATED'|null,
     *     RelatedResourceCount?: int<0, max>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
