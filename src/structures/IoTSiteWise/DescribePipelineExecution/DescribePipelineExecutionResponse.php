<?php

namespace Sunaoka\Aws\Structures\IoTSiteWise\DescribePipelineExecution;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $pipelineExecutionId
 * @property string $pipelineName
 * @property string $workspaceName
 * @property string $pipelineVersion
 * @property Shapes\PipelineExecutionStatus $status
 * @property \Aws\Api\DateTimeResult|null $startTime
 * @property \Aws\Api\DateTimeResult|null $endTime
 * @property Shapes\ExecutionEnvironmentVariables $requestEnvironmentVariables
 * @property Shapes\MountOverrides|null $requestMountOverrides
 * @property int<0, 2>|null $executionPriority
 * @property Shapes\ArtifactsPersistenceConfiguration|null $artifactsPersistenceConfiguration
 * @property 'AVAILABLE'|'DELETING'|'DELETED'|null $artifactsPersistenceStatus
 * @property \Aws\Api\DateTimeResult|null $artifactsPersistenceExpiresAt
 * @property list<Shapes\ComputeNodeExecutionDetails> $computeNodeExecutionDetails
 * @property string|null $nextToken
 */
class DescribePipelineExecutionResponse extends Response
{
}
