<?php

namespace Sunaoka\Aws\Structures\ECRPublic\GetDownloadUrlForPublisherReport;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $reportId
 */
class GetDownloadUrlForPublisherReportRequest extends Request
{
    /**
     * @param array{reportId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
