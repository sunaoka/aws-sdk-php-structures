<?php

namespace Sunaoka\Aws\Structures\Assurance\ListAssessmentOutcomes;

trait ListAssessmentOutcomesTrait
{
    /**
     * @param ListAssessmentOutcomesRequest $args
     * @return ListAssessmentOutcomesResponse
     */
    public function listAssessmentOutcomes(ListAssessmentOutcomesRequest $args)
    {
        $result = parent::listAssessmentOutcomes($args->toArray());
        return new ListAssessmentOutcomesResponse($result->toArray());
    }
}
