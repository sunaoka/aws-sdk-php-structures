<?php

namespace Sunaoka\Aws\Structures\MarketplaceDiscovery\BatchGetOffer\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'EMAIL'|'PHONE_NUMBER'|'LINK'|'OTHER' $contentType
 * @property string $value
 * @property string|null $displayName
 * @property 'IN_NO_PERMANENT_ESTABLISHMENT_DECLARATION'|'IN_TAX_RESIDENCY_CERTIFICATE'|'IN_FORM_41' $documentType
 */
class SellerComplianceDocument extends Shape
{
    /**
     * @param array{
     *     contentType: 'EMAIL'|'PHONE_NUMBER'|'LINK'|'OTHER',
     *     value: string,
     *     displayName?: string|null,
     *     documentType: 'IN_NO_PERMANENT_ESTABLISHMENT_DECLARATION'|'IN_TAX_RESIDENCY_CERTIFICATE'|'IN_FORM_41'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
