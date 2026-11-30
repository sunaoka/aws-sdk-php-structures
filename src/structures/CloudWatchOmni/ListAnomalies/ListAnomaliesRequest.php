<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\IntelligenceTimeRange|null $timeRange
 * @property list<string>|null $services
 * @property list<'logs'|'metrics'|'traces'>|null $signalTypes
 * @property int<1, 100>|null $maxResults
 * @property string|null $nextToken
 * @property 'info'|'low'|'medium'|'high'|'critical'|null $severity
 * @property list<string>|null $sourceAccountId
 * @property list<string>|null $anomalyIds
 */
class ListAnomaliesRequest extends Request
{
    /**
     * @param array{
     *     timeRange?: Shapes\IntelligenceTimeRange|null,
     *     services?: list<string>|null,
     *     signalTypes?: list<'logs'|'metrics'|'traces'>|null,
     *     maxResults?: int<1, 100>|null,
     *     nextToken?: string|null,
     *     severity?: 'info'|'low'|'medium'|'high'|'critical'|null,
     *     sourceAccountId?: list<string>|null,
     *     anomalyIds?: list<string>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
