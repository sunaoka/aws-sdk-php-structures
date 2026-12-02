<?php

namespace Sunaoka\Aws\Structures\ACMPCA\CreateCertificateAuthorityAssociation;

trait CreateCertificateAuthorityAssociationTrait
{
    /**
     * @param CreateCertificateAuthorityAssociationRequest $args
     * @return void
     */
    public function createCertificateAuthorityAssociation(CreateCertificateAuthorityAssociationRequest $args)
    {
        parent::createCertificateAuthorityAssociation($args->toArray());
    }
}
