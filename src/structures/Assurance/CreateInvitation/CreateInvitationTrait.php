<?php

namespace Sunaoka\Aws\Structures\Assurance\CreateInvitation;

trait CreateInvitationTrait
{
    /**
     * @param CreateInvitationRequest $args
     * @return CreateInvitationResponse
     */
    public function createInvitation(CreateInvitationRequest $args)
    {
        $result = parent::createInvitation($args->toArray());
        return new CreateInvitationResponse($result->toArray());
    }
}
