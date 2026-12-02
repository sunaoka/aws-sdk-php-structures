<?php

namespace Sunaoka\Aws\Structures\Assurance\StartAssessmentReportExport;

trait StartAssessmentReportExportTrait
{
    /**
     * @param StartAssessmentReportExportRequest $args
     * @return StartAssessmentReportExportResponse
     */
    public function startAssessmentReportExport(StartAssessmentReportExportRequest $args)
    {
        $result = parent::startAssessmentReportExport($args->toArray());
        return new StartAssessmentReportExportResponse($result->toArray());
    }
}
