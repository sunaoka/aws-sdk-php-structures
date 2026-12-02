<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteInvitation;

trait DeleteInvitationTrait
{
    /**
     * @param DeleteInvitationRequest $args
     * @return DeleteInvitationResponse
     */
    public function deleteInvitation(DeleteInvitationRequest $args)
    {
        $result = parent::deleteInvitation($args->toArray());
        return new DeleteInvitationResponse($result->toArray());
    }
}
