<?php

namespace Sunaoka\Aws\Structures\ACMPCA\ListCertificateAuthorities\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'PRIMARY'|'REPLICA'|null $MultiRegionType
 */
class MultiRegionConfiguration extends Shape
{
    /**
     * @param array{MultiRegionType?: 'PRIMARY'|'REPLICA'|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
