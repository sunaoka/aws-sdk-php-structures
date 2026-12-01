<?php

namespace Sunaoka\Aws\Structures\SageMaker\ListCandidates;

trait ListCandidatesTrait
{
    /**
     * @param ListCandidatesRequest $args
     * @return ListCandidatesResponse
     */
    public function listCandidates(ListCandidatesRequest $args)
    {
        $result = parent::listCandidates($args->toArray());
        return new ListCandidatesResponse($result->toArray());
    }
}
