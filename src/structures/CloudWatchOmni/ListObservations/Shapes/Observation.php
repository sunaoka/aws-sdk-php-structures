<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListObservations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $observationId
 * @property string $accountId
 * @property string $title
 * @property string $summary
 * @property 'LOW'|'MEDIUM'|'HIGH' $severity
 * @property 'ACTIVE'|'INACTIVE' $status
 * @property string $reasoning
 * @property list<string> $anomalies
 * @property list<ObservationNode>|null $affectedNodes
 * @property list<RelatedChange>|null $relatedChanges
 * @property \Aws\Api\DateTimeResult $createdAt
 * @property \Aws\Api\DateTimeResult $updatedAt
 */
class Observation extends Shape
{
    /**
     * @param array{
     *     observationId: string,
     *     accountId: string,
     *     title: string,
     *     summary: string,
     *     severity: 'LOW'|'MEDIUM'|'HIGH',
     *     status: 'ACTIVE'|'INACTIVE',
     *     reasoning: string,
     *     anomalies: list<string>,
     *     affectedNodes?: list<ObservationNode>|null,
     *     relatedChanges?: list<RelatedChange>|null,
     *     createdAt: \Aws\Api\DateTimeResult,
     *     updatedAt: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
