<?php

namespace Sunaoka\Aws\Structures\Context\AcceptCurationProposal;

trait AcceptCurationProposalTrait
{
    /**
     * @param AcceptCurationProposalRequest $args
     * @return AcceptCurationProposalResponse
     */
    public function acceptCurationProposal(AcceptCurationProposalRequest $args)
    {
        $result = parent::acceptCurationProposal($args->toArray());
        return new AcceptCurationProposalResponse($result->toArray());
    }
}
