<?php

namespace Sunaoka\Aws\Structures\Assurance\GetInvitation;

trait GetInvitationTrait
{
    /**
     * @param GetInvitationRequest $args
     * @return GetInvitationResponse
     */
    public function getInvitation(GetInvitationRequest $args)
    {
        $result = parent::getInvitation($args->toArray());
        return new GetInvitationResponse($result->toArray());
    }
}
