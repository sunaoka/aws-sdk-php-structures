<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateAppPaymentRegistration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $countryCode
 * @property string|null $state
 * @property string $collectionType
 * @property 'SALES_USE'|'RETAIL_DELIVERY_FEE'|'VAT'|'VAT_OSS'|'VAT_IOSS'|'GST'|'FEDERAL_EIN'|'CPF'|'CNPJ'|'SST'|'TIN'|'NIP'|'NPWP'|'NCID'|null $registrationType
 * @property string|null $registrationId
 * @property string|null $locality
 */
class TaxRegistration extends Shape
{
    /**
     * @param array{
     *     countryCode: string,
     *     state?: string|null,
     *     collectionType: string,
     *     registrationType?: 'SALES_USE'|'RETAIL_DELIVERY_FEE'|'VAT'|'VAT_OSS'|'VAT_IOSS'|'GST'|'FEDERAL_EIN'|'CPF'|'CNPJ'|'SST'|'TIN'|'NIP'|'NPWP'|'NCID'|null,
     *     registrationId?: string|null,
     *     locality?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
