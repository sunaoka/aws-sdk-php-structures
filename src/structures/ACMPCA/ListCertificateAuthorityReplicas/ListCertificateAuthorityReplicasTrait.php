<?php

namespace Sunaoka\Aws\Structures\ACMPCA\ListCertificateAuthorityReplicas;

trait ListCertificateAuthorityReplicasTrait
{
    /**
     * @param ListCertificateAuthorityReplicasRequest $args
     * @return ListCertificateAuthorityReplicasResponse
     */
    public function listCertificateAuthorityReplicas(ListCertificateAuthorityReplicasRequest $args)
    {
        $result = parent::listCertificateAuthorityReplicas($args->toArray());
        return new ListCertificateAuthorityReplicasResponse($result->toArray());
    }
}
