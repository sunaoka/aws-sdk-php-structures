<?php

namespace Sunaoka\Aws\Structures\Assurance\ListInboundInvitations;

trait ListInboundInvitationsTrait
{
    /**
     * @param ListInboundInvitationsRequest $args
     * @return ListInboundInvitationsResponse
     */
    public function listInboundInvitations(ListInboundInvitationsRequest $args)
    {
        $result = parent::listInboundInvitations($args->toArray());
        return new ListInboundInvitationsResponse($result->toArray());
    }
}
