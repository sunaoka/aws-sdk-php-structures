<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CreateIngestionJob\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $IngestionJobId
 * @property string|null $Arn
 * @property string|null $DomainArn
 * @property string|null $DomainName
 * @property string|null $IngestionJobName
 * @property string|null $IndexName
 * @property string|null $FailureIndexName
 * @property IngestionJobSource|null $Source
 * @property 'CREATING'|'ACTIVE'|'COMPLETED'|'CANCELLING'|'CANCELLED'|'FAILED'|'CREATE_FAILED'|'CANCEL_FAILED'|null $Status
 * @property \Aws\Api\DateTimeResult|null $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 * @property 'STARTING'|'SCANNING'|'INGESTION_IN_PROGRESS'|'INGESTION_COMPLETE'|'STOPPED'|'FAILED'|null $State
 * @property IngestionStatistics|null $Statistics
 * @property list<IngestionIssue>|null $FailureReasons
 * @property list<IngestionIssue>|null $ActiveAlerts
 */
class IngestionJobDetail extends Shape
{
    /**
     * @param array{
     *     IngestionJobId?: string|null,
     *     Arn?: string|null,
     *     DomainArn?: string|null,
     *     DomainName?: string|null,
     *     IngestionJobName?: string|null,
     *     IndexName?: string|null,
     *     FailureIndexName?: string|null,
     *     Source?: IngestionJobSource|null,
     *     Status?: 'CREATING'|'ACTIVE'|'COMPLETED'|'CANCELLING'|'CANCELLED'|'FAILED'|'CREATE_FAILED'|'CANCEL_FAILED'|null,
     *     CreatedAt?: \Aws\Api\DateTimeResult|null,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null,
     *     State?: 'STARTING'|'SCANNING'|'INGESTION_IN_PROGRESS'|'INGESTION_COMPLETE'|'STOPPED'|'FAILED'|null,
     *     Statistics?: IngestionStatistics|null,
     *     FailureReasons?: list<IngestionIssue>|null,
     *     ActiveAlerts?: list<IngestionIssue>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
