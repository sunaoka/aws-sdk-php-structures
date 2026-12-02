<?php

namespace Sunaoka\Aws\Structures\Assurance\GetAssessmentReportExport;

trait GetAssessmentReportExportTrait
{
    /**
     * @param GetAssessmentReportExportRequest $args
     * @return GetAssessmentReportExportResponse
     */
    public function getAssessmentReportExport(GetAssessmentReportExportRequest $args)
    {
        $result = parent::getAssessmentReportExport($args->toArray());
        return new GetAssessmentReportExportResponse($result->toArray());
    }
}
