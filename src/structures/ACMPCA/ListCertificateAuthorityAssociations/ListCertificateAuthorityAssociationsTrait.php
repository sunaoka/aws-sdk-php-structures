<?php

namespace Sunaoka\Aws\Structures\ACMPCA\ListCertificateAuthorityAssociations;

trait ListCertificateAuthorityAssociationsTrait
{
    /**
     * @param ListCertificateAuthorityAssociationsRequest $args
     * @return ListCertificateAuthorityAssociationsResponse
     */
    public function listCertificateAuthorityAssociations(ListCertificateAuthorityAssociationsRequest $args)
    {
        $result = parent::listCertificateAuthorityAssociations($args->toArray());
        return new ListCertificateAuthorityAssociationsResponse($result->toArray());
    }
}
