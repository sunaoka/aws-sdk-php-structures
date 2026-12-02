<?php

namespace Sunaoka\Aws\Structures\ACMPCA\BatchCreateCertificateAuthorityReplica;

trait BatchCreateCertificateAuthorityReplicaTrait
{
    /**
     * @param BatchCreateCertificateAuthorityReplicaRequest $args
     * @return BatchCreateCertificateAuthorityReplicaResponse
     */
    public function batchCreateCertificateAuthorityReplica(BatchCreateCertificateAuthorityReplicaRequest $args)
    {
        $result = parent::batchCreateCertificateAuthorityReplica($args->toArray());
        return new BatchCreateCertificateAuthorityReplicaResponse($result->toArray());
    }
}
