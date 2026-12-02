<?php

namespace Sunaoka\Aws\Structures\ACMPCA\ListCertificateAuthorityAssociations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ServiceAffiliationCode
 */
class ServiceAffiliation extends Shape
{
    /**
     * @param array{ServiceAffiliationCode: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
