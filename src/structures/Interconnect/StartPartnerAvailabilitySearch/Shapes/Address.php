<?php

namespace Sunaoka\Aws\Structures\Interconnect\StartPartnerAvailabilitySearch\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $street
 * @property string|null $addressNumber
 * @property string $locality
 * @property string $region
 * @property string $postalCode
 * @property string $country
 */
class Address extends Shape
{
    /**
     * @param array{
     *     street: string,
     *     addressNumber?: string|null,
     *     locality: string,
     *     region: string,
     *     postalCode: string,
     *     country: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
