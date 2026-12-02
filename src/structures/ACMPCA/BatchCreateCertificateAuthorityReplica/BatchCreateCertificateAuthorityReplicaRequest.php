<?php

namespace Sunaoka\Aws\Structures\ACMPCA\BatchCreateCertificateAuthorityReplica;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CertificateAuthorityArn
 * @property list<Shapes\BatchCreateCertificateAuthorityReplicaRequestEntry> $Replicas
 */
class BatchCreateCertificateAuthorityReplicaRequest extends Request
{
    /**
     * @param array{
     *     CertificateAuthorityArn: string,
     *     Replicas: list<Shapes\BatchCreateCertificateAuthorityReplicaRequestEntry>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
