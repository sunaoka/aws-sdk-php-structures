<?php

namespace Sunaoka\Aws\Structures\Acm\UpdateMemberCertificateAuthority;

trait UpdateMemberCertificateAuthorityTrait
{
    /**
     * @param UpdateMemberCertificateAuthorityRequest $args
     * @return UpdateMemberCertificateAuthorityResponse
     */
    public function updateMemberCertificateAuthority(UpdateMemberCertificateAuthorityRequest $args)
    {
        $result = parent::updateMemberCertificateAuthority($args->toArray());
        return new UpdateMemberCertificateAuthorityResponse($result->toArray());
    }
}
