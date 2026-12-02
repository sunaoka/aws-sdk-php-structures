<?php

namespace Sunaoka\Aws\Structures\Assurance\GetAssessmentReportContent;

trait GetAssessmentReportContentTrait
{
    /**
     * @param GetAssessmentReportContentRequest $args
     * @return GetAssessmentReportContentResponse
     */
    public function getAssessmentReportContent(GetAssessmentReportContentRequest $args)
    {
        $result = parent::getAssessmentReportContent($args->toArray());
        return new GetAssessmentReportContentResponse($result->toArray());
    }
}
