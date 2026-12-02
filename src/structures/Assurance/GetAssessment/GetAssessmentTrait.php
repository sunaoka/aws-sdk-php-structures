<?php

namespace Sunaoka\Aws\Structures\Assurance\GetAssessment;

trait GetAssessmentTrait
{
    /**
     * @param GetAssessmentRequest $args
     * @return GetAssessmentResponse
     */
    public function getAssessment(GetAssessmentRequest $args)
    {
        $result = parent::getAssessment($args->toArray());
        return new GetAssessmentResponse($result->toArray());
    }
}
