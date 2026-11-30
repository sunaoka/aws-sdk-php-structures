<?php

namespace Sunaoka\Aws\Structures\Acm\ListInventoryRelatedResources\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AcmMetadataCertificate|null $AcmCertificate
 * @property PrivateCaMetadataCertificateAuthority|null $PcaCertificateAuthority
 */
class InventoryRelatedResourceMetadata extends Shape
{
    /**
     * @param array{
     *     AcmCertificate?: AcmMetadataCertificate|null,
     *     PcaCertificateAuthority?: PrivateCaMetadataCertificateAuthority|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
