<?php

namespace Sunaoka\Aws\Structures\ACMPCA\CreateCertificateAuthorityReplica;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CertificateAuthorityArn
 * @property string $ReplicaRegion
 * @property list<Shapes\Tag>|null $Tags
 * @property string|null $IdempotencyToken
 */
class CreateCertificateAuthorityReplicaRequest extends Request
{
    /**
     * @param array{
     *     CertificateAuthorityArn: string,
     *     ReplicaRegion: string,
     *     Tags?: list<Shapes\Tag>|null,
     *     IdempotencyToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
