<?php

namespace Sunaoka\Aws\Structures\Acm\RevokeMemberCertificate;

trait RevokeMemberCertificateTrait
{
    /**
     * @param RevokeMemberCertificateRequest $args
     * @return RevokeMemberCertificateResponse
     */
    public function revokeMemberCertificate(RevokeMemberCertificateRequest $args)
    {
        $result = parent::revokeMemberCertificate($args->toArray());
        return new RevokeMemberCertificateResponse($result->toArray());
    }
}
