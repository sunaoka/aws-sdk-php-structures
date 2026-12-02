<?php

namespace Sunaoka\Aws\Structures\Assurance\ListOutboundInvitations;

trait ListOutboundInvitationsTrait
{
    /**
     * @param ListOutboundInvitationsRequest $args
     * @return ListOutboundInvitationsResponse
     */
    public function listOutboundInvitations(ListOutboundInvitationsRequest $args)
    {
        $result = parent::listOutboundInvitations($args->toArray());
        return new ListOutboundInvitationsResponse($result->toArray());
    }
}
