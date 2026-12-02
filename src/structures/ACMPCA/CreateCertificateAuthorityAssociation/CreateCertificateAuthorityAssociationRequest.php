<?php

namespace Sunaoka\Aws\Structures\ACMPCA\CreateCertificateAuthorityAssociation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CertificateAuthorityArn
 * @property string $AssociatedResourceArn
 */
class CreateCertificateAuthorityAssociationRequest extends Request
{
    /**
     * @param array{
     *     CertificateAuthorityArn: string,
     *     AssociatedResourceArn: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
