<?php

namespace Sunaoka\Aws\Structures\Context\GetCurationProposal;

trait GetCurationProposalTrait
{
    /**
     * @param GetCurationProposalRequest $args
     * @return GetCurationProposalResponse
     */
    public function getCurationProposal(GetCurationProposalRequest $args)
    {
        $result = parent::getCurationProposal($args->toArray());
        return new GetCurationProposalResponse($result->toArray());
    }
}
