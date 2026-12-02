<?php

namespace Sunaoka\Aws\Structures\ACMPCA\BatchCreateCertificateAuthorityReplica\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ReplicaRegion
 * @property list<Tag>|null $Tags
 * @property string $IdempotencyToken
 */
class BatchCreateCertificateAuthorityReplicaRequestEntry extends Shape
{
    /**
     * @param array{
     *     ReplicaRegion: string,
     *     Tags?: list<Tag>|null,
     *     IdempotencyToken: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
