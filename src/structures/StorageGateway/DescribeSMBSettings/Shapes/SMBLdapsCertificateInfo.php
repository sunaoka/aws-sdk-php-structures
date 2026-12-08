<?php

namespace Sunaoka\Aws\Structures\StorageGateway\DescribeSMBSettings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $CommonName
 * @property string|null $Issuer
 * @property \Aws\Api\DateTimeResult|null $ExpiresAt
 * @property \Aws\Api\DateTimeResult|null $ImportedAt
 */
class SMBLdapsCertificateInfo extends Shape
{
    /**
     * @param array{
     *     CommonName?: string|null,
     *     Issuer?: string|null,
     *     ExpiresAt?: \Aws\Api\DateTimeResult|null,
     *     ImportedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
