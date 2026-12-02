<?php

namespace Sunaoka\Aws\Structures\ACMPCA\CreateCertificateAuthorityReplica;

trait CreateCertificateAuthorityReplicaTrait
{
    /**
     * @param CreateCertificateAuthorityReplicaRequest $args
     * @return CreateCertificateAuthorityReplicaResponse
     */
    public function createCertificateAuthorityReplica(CreateCertificateAuthorityReplicaRequest $args)
    {
        $result = parent::createCertificateAuthorityReplica($args->toArray());
        return new CreateCertificateAuthorityReplicaResponse($result->toArray());
    }
}
