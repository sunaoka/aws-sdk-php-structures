<?php

namespace Sunaoka\Aws\Structures\ACMPCA\DeleteCertificateAuthorityAssociation;

trait DeleteCertificateAuthorityAssociationTrait
{
    /**
     * @param DeleteCertificateAuthorityAssociationRequest $args
     * @return void
     */
    public function deleteCertificateAuthorityAssociation(DeleteCertificateAuthorityAssociationRequest $args)
    {
        parent::deleteCertificateAuthorityAssociation($args->toArray());
    }
}
