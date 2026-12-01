<?php

namespace Sunaoka\Aws\Structures\ECRPublic\ListPublisherReports;

trait ListPublisherReportsTrait
{
    /**
     * @param ListPublisherReportsRequest $args
     * @return ListPublisherReportsResponse
     */
    public function listPublisherReports(ListPublisherReportsRequest $args)
    {
        $result = parent::listPublisherReports($args->toArray());
        return new ListPublisherReportsResponse($result->toArray());
    }
}
