<?php

namespace Sunaoka\Aws\Structures\Acm\RestoreMemberCertificateAuthority;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CertificateAuthorityArn
 */
class RestoreMemberCertificateAuthorityRequest extends Request
{
    /**
     * @param array{CertificateAuthorityArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
