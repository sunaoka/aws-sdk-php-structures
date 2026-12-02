<?php

namespace Sunaoka\Aws\Structures\Sts\GetCertificate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CertificateSigningRequest
 * @property int<3600, 43200>|null $MaxDurationSeconds
 */
class GetCertificateRequest extends Request
{
    /**
     * @param array{
     *     CertificateSigningRequest: string,
     *     MaxDurationSeconds?: int<3600, 43200>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
