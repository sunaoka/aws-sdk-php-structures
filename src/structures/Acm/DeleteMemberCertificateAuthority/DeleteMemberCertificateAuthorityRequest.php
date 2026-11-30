<?php

namespace Sunaoka\Aws\Structures\Acm\DeleteMemberCertificateAuthority;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CertificateAuthorityArn
 * @property int<7, 30>|null $PermanentDeletionTimeInDays
 */
class DeleteMemberCertificateAuthorityRequest extends Request
{
    /**
     * @param array{
     *     CertificateAuthorityArn: string,
     *     PermanentDeletionTimeInDays?: int<7, 30>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
