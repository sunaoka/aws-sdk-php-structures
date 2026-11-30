<?php

namespace Sunaoka\Aws\Structures\Acm\UpdateMemberCertificateOptions;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $CertificateArn
 * @property Shapes\AcmCertificateOptions $Options
 */
class UpdateMemberCertificateOptionsRequest extends Request
{
    /**
     * @param array{
     *     CertificateArn: string,
     *     Options: Shapes\AcmCertificateOptions
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
