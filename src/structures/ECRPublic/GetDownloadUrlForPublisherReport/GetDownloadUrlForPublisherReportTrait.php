<?php

namespace Sunaoka\Aws\Structures\ECRPublic\GetDownloadUrlForPublisherReport;

trait GetDownloadUrlForPublisherReportTrait
{
    /**
     * @param GetDownloadUrlForPublisherReportRequest $args
     * @return GetDownloadUrlForPublisherReportResponse
     */
    public function getDownloadUrlForPublisherReport(GetDownloadUrlForPublisherReportRequest $args)
    {
        $result = parent::getDownloadUrlForPublisherReport($args->toArray());
        return new GetDownloadUrlForPublisherReportResponse($result->toArray());
    }
}
