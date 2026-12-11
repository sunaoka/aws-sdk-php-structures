<?php

namespace Sunaoka\Aws\Structures\OpenSearchService\CreateIngestionStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $IngestionStreamId
 * @property string|null $Arn
 * @property string|null $DomainArn
 * @property string|null $DomainName
 * @property string|null $IngestionStreamName
 * @property string|null $IndexName
 * @property string|null $FailureIndexName
 * @property IngestionStreamSource|null $Source
 * @property string|null $RoleArn
 * @property 'CREATING'|'ACTIVE'|'DELETING'|'DELETED'|'CREATE_FAILED'|'DELETE_FAILED'|null $Status
 * @property \Aws\Api\DateTimeResult|null $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 * @property 'STARTING'|'SCANNING'|'INGESTION_IN_PROGRESS'|'INGESTION_COMPLETE'|'STOPPED'|'FAILED'|null $State
 * @property IngestionStatistics|null $Statistics
 * @property list<IngestionIssue>|null $FailureReasons
 * @property list<IngestionIssue>|null $ActiveAlerts
 */
class IngestionStreamDetail extends Shape
{
    /**
     * @param array{
     *     IngestionStreamId?: string|null,
     *     Arn?: string|null,
     *     DomainArn?: string|null,
     *     DomainName?: string|null,
     *     IngestionStreamName?: string|null,
     *     IndexName?: string|null,
     *     FailureIndexName?: string|null,
     *     Source?: IngestionStreamSource|null,
     *     RoleArn?: string|null,
     *     Status?: 'CREATING'|'ACTIVE'|'DELETING'|'DELETED'|'CREATE_FAILED'|'DELETE_FAILED'|null,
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
