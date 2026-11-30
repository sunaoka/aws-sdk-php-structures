<?php

namespace Sunaoka\Aws\Structures\Acm\DeleteMemberCertificate;

trait DeleteMemberCertificateTrait
{
    /**
     * @param DeleteMemberCertificateRequest $args
     * @return DeleteMemberCertificateResponse
     */
    public function deleteMemberCertificate(DeleteMemberCertificateRequest $args)
    {
        $result = parent::deleteMemberCertificate($args->toArray());
        return new DeleteMemberCertificateResponse($result->toArray());
    }
}
