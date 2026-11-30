<?php

namespace Sunaoka\Aws\Structures\Acm\UpdateMemberCertificateOptions;

trait UpdateMemberCertificateOptionsTrait
{
    /**
     * @param UpdateMemberCertificateOptionsRequest $args
     * @return UpdateMemberCertificateOptionsResponse
     */
    public function updateMemberCertificateOptions(UpdateMemberCertificateOptionsRequest $args)
    {
        $result = parent::updateMemberCertificateOptions($args->toArray());
        return new UpdateMemberCertificateOptionsResponse($result->toArray());
    }
}
