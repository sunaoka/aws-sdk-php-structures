<?php

namespace Sunaoka\Aws\Structures\ECRPublic\ListPublisherReports;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'SUMMARY'|'TRENDS'|null $reportType
 * @property 'WEEKLY'|'MONTHLY'|null $granularity
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 */
class ListPublisherReportsRequest extends Request
{
    /**
     * @param array{
     *     reportType?: 'SUMMARY'|'TRENDS'|null,
     *     granularity?: 'WEEKLY'|'MONTHLY'|null,
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
