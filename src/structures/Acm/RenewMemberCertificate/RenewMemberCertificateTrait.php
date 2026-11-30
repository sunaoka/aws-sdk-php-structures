<?php

namespace Sunaoka\Aws\Structures\Acm\RenewMemberCertificate;

trait RenewMemberCertificateTrait
{
    /**
     * @param RenewMemberCertificateRequest $args
     * @return RenewMemberCertificateResponse
     */
    public function renewMemberCertificate(RenewMemberCertificateRequest $args)
    {
        $result = parent::renewMemberCertificate($args->toArray());
        return new RenewMemberCertificateResponse($result->toArray());
    }
}
