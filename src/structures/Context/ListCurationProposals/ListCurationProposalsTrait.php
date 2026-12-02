<?php

namespace Sunaoka\Aws\Structures\Context\ListCurationProposals;

trait ListCurationProposalsTrait
{
    /**
     * @param ListCurationProposalsRequest $args
     * @return ListCurationProposalsResponse
     */
    public function listCurationProposals(ListCurationProposalsRequest $args)
    {
        $result = parent::listCurationProposals($args->toArray());
        return new ListCurationProposalsResponse($result->toArray());
    }
}
