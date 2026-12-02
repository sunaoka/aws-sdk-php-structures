<?php

namespace Sunaoka\Aws\Structures\Athena\BatchGetQueryExecution\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $QueryExecutionId
 * @property string|null $Query
 * @property 'DDL'|'DML'|'UTILITY'|null $StatementType
 * @property ManagedQueryResultsConfiguration|null $ManagedQueryResultsConfiguration
 * @property ResultConfiguration|null $ResultConfiguration
 * @property ResultReuseConfiguration|null $ResultReuseConfiguration
 * @property QueryExecutionContext|null $QueryExecutionContext
 * @property QueryExecutionStatus|null $Status
 * @property QueryExecutionStatistics|null $Statistics
 * @property string|null $WorkGroup
 * @property EngineVersion|null $EngineVersion
 * @property list<string>|null $ExecutionParameters
 * @property string|null $SubstatementType
 * @property QueryResultsS3AccessGrantsConfiguration|null $QueryResultsS3AccessGrantsConfiguration
 * @property EngineConfiguration|null $EngineConfiguration
 * @property CompatibilityResult|null $CompatibilityResult
 * @property CompatibilityContext|null $CompatibilityContext
 */
class QueryExecution extends Shape
{
    /**
     * @param array{
     *     QueryExecutionId?: string|null,
     *     Query?: string|null,
     *     StatementType?: 'DDL'|'DML'|'UTILITY'|null,
     *     ManagedQueryResultsConfiguration?: ManagedQueryResultsConfiguration|null,
     *     ResultConfiguration?: ResultConfiguration|null,
     *     ResultReuseConfiguration?: ResultReuseConfiguration|null,
     *     QueryExecutionContext?: QueryExecutionContext|null,
     *     Status?: QueryExecutionStatus|null,
     *     Statistics?: QueryExecutionStatistics|null,
     *     WorkGroup?: string|null,
     *     EngineVersion?: EngineVersion|null,
     *     ExecutionParameters?: list<string>|null,
     *     SubstatementType?: string|null,
     *     QueryResultsS3AccessGrantsConfiguration?: QueryResultsS3AccessGrantsConfiguration|null,
     *     EngineConfiguration?: EngineConfiguration|null,
     *     CompatibilityResult?: CompatibilityResult|null,
     *     CompatibilityContext?: CompatibilityContext|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
