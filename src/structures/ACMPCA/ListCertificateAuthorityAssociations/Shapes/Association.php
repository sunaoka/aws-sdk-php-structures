<?php

namespace Sunaoka\Aws\Structures\ACMPCA\ListCertificateAuthorityAssociations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $CertificateAuthorityArn
 * @property string|null $AssociatedResourceArn
 * @property \Aws\Api\DateTimeResult|null $CreatedAt
 */
class Association extends Shape
{
    /**
     * @param array{
     *     CertificateAuthorityArn?: string|null,
     *     AssociatedResourceArn?: string|null,
     *     CreatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
