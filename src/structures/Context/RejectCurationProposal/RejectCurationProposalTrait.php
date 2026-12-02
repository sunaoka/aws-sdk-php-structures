<?php

namespace Sunaoka\Aws\Structures\Context\RejectCurationProposal;

trait RejectCurationProposalTrait
{
    /**
     * @param RejectCurationProposalRequest $args
     * @return RejectCurationProposalResponse
     */
    public function rejectCurationProposal(RejectCurationProposalRequest $args)
    {
        $result = parent::rejectCurationProposal($args->toArray());
        return new RejectCurationProposalResponse($result->toArray());
    }
}
