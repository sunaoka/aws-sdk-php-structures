<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryRelatedResources\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ACM_CERTIFICATE'|'PCA_CERTIFICATE'|'PCA_CERTIFICATE_AUTHORITY' $ResourceType
 * @property string $ResourceArn
 * @property 'AMAZON_ISSUED'|'PRIVATE_CA_ISSUED'|'IMPORTED'|'EXTERNAL'|'PRIVATE_CA_DIRECT'|null $IssuanceType
 * @property 'CURRENT'|'REPLACED'|null $AssociationStatus
 * @property InventoryRelatedResourceMetadata|null $Metadata
 */
class InventoryRelatedResource extends Shape
{
    /**
     * @param array{
     *     ResourceType: 'ACM_CERTIFICATE'|'PCA_CERTIFICATE'|'PCA_CERTIFICATE_AUTHORITY',
     *     ResourceArn: string,
     *     IssuanceType?: 'AMAZON_ISSUED'|'PRIVATE_CA_ISSUED'|'IMPORTED'|'EXTERNAL'|'PRIVATE_CA_DIRECT'|null,
     *     AssociationStatus?: 'CURRENT'|'REPLACED'|null,
     *     Metadata?: InventoryRelatedResourceMetadata|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
