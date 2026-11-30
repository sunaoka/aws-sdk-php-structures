<?php

namespace Sunaoka\Aws\Structures\Acm\DeleteMemberCertificateAuthority;

trait DeleteMemberCertificateAuthorityTrait
{
    /**
     * @param DeleteMemberCertificateAuthorityRequest $args
     * @return DeleteMemberCertificateAuthorityResponse
     */
    public function deleteMemberCertificateAuthority(DeleteMemberCertificateAuthorityRequest $args)
    {
        $result = parent::deleteMemberCertificateAuthority($args->toArray());
        return new DeleteMemberCertificateAuthorityResponse($result->toArray());
    }
}
