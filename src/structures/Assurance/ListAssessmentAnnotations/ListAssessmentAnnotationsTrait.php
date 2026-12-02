<?php

namespace Sunaoka\Aws\Structures\Assurance\ListAssessmentAnnotations;

trait ListAssessmentAnnotationsTrait
{
    /**
     * @param ListAssessmentAnnotationsRequest $args
     * @return ListAssessmentAnnotationsResponse
     */
    public function listAssessmentAnnotations(ListAssessmentAnnotationsRequest $args)
    {
        $result = parent::listAssessmentAnnotations($args->toArray());
        return new ListAssessmentAnnotationsResponse($result->toArray());
    }
}
