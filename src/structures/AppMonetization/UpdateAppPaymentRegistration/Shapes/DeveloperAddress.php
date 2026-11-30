<?php

namespace Sunaoka\Aws\Structures\AppMonetization\UpdateAppPaymentRegistration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $street1
 * @property string|null $street2
 * @property string $city
 * @property string $state
 * @property string $postalCode
 * @property string $country
 */
class DeveloperAddress extends Shape
{
    /**
     * @param array{
     *     street1: string,
     *     street2?: string|null,
     *     city: string,
     *     state: string,
     *     postalCode: string,
     *     country: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
