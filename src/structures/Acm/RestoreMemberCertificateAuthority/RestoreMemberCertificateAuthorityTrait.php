<?php

namespace Sunaoka\Aws\Structures\Acm\RestoreMemberCertificateAuthority;

trait RestoreMemberCertificateAuthorityTrait
{
    /**
     * @param RestoreMemberCertificateAuthorityRequest $args
     * @return RestoreMemberCertificateAuthorityResponse
     */
    public function restoreMemberCertificateAuthority(RestoreMemberCertificateAuthorityRequest $args)
    {
        $result = parent::restoreMemberCertificateAuthority($args->toArray());
        return new RestoreMemberCertificateAuthorityResponse($result->toArray());
    }
}
