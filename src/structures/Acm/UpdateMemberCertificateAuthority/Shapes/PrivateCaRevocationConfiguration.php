<?php

namespace Sunaoka\Aws\Structures\Acm\UpdateMemberCertificateAuthority\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PrivateCaCrlConfiguration|null $CrlConfiguration
 * @property PrivateCaOcspConfiguration|null $OcspConfiguration
 */
class PrivateCaRevocationConfiguration extends Shape
{
    /**
     * @param array{
     *     CrlConfiguration?: PrivateCaCrlConfiguration|null,
     *     OcspConfiguration?: PrivateCaOcspConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
