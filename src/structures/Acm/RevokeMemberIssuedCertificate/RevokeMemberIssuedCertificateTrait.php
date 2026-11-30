<?php

namespace Sunaoka\Aws\Structures\Acm\RevokeMemberIssuedCertificate;

trait RevokeMemberIssuedCertificateTrait
{
    /**
     * @param RevokeMemberIssuedCertificateRequest $args
     * @return RevokeMemberIssuedCertificateResponse
     */
    public function revokeMemberIssuedCertificate(RevokeMemberIssuedCertificateRequest $args)
    {
        $result = parent::revokeMemberIssuedCertificate($args->toArray());
        return new RevokeMemberIssuedCertificateResponse($result->toArray());
    }
}
