<?php

namespace Sunaoka\Aws\Structures\PcaConnectorAd\UpdateTemplate\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ValidityPeriod $ValidityPeriod
 * @property ValidityPeriod $RenewalPeriod
 */
class CertificateValidity extends Shape
{
    /**
     * @param array{
     *     ValidityPeriod: ValidityPeriod,
     *     RenewalPeriod: ValidityPeriod
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
