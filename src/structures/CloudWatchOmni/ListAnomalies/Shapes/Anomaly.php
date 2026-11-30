<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListAnomalies\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $anomalyId
 * @property string $service
 * @property 'logs'|'metrics'|'traces' $signalType
 * @property string|null $anomalyType
 * @property 'info'|'low'|'medium'|'high'|'critical'|null $severity
 * @property string|null $description
 * @property \Aws\Api\DateTimeResult|null $lastSeenAt
 * @property \Aws\Api\DateTimeResult|null $firstSeenAt
 * @property array<string, string>|null $details
 * @property string|null $title
 * @property int|null $occurrenceCount
 * @property string|null $sourceAccountId
 * @property string|null $sourceRegion
 * @property string|null $nodeId
 * @property 'SERVICE'|'RESOURCE'|'REMOTE_SERVICE'|null $nodeType
 * @property string|null $cloudProvider
 * @property list<Evidence>|null $evidenceSamples
 */
class Anomaly extends Shape
{
    /**
     * @param array{
     *     anomalyId: string,
     *     service: string,
     *     signalType: 'logs'|'metrics'|'traces',
     *     anomalyType?: string|null,
     *     severity?: 'info'|'low'|'medium'|'high'|'critical'|null,
     *     description?: string|null,
     *     lastSeenAt?: \Aws\Api\DateTimeResult|null,
     *     firstSeenAt?: \Aws\Api\DateTimeResult|null,
     *     details?: array<string, string>|null,
     *     title?: string|null,
     *     occurrenceCount?: int|null,
     *     sourceAccountId?: string|null,
     *     sourceRegion?: string|null,
     *     nodeId?: string|null,
     *     nodeType?: 'SERVICE'|'RESOURCE'|'REMOTE_SERVICE'|null,
     *     cloudProvider?: string|null,
     *     evidenceSamples?: list<Evidence>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
