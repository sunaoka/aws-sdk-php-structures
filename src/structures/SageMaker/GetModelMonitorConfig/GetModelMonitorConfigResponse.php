<?php

namespace Sunaoka\Aws\Structures\SageMaker\GetModelMonitorConfig;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $ModelMonitorConfigArn
 * @property string $ModelMonitorConfigName
 * @property Shapes\MonitoringSource $MonitoringSource
 * @property Shapes\EvaluationConfig|null $EvaluationConfig
 * @property Shapes\ModelMonitorScheduleConfig $ScheduleConfig
 * @property 'Creating'|'Active'|'Inactive'|'Updating'|'Deleting'|'Failed'|'DeleteFailed' $Status
 * @property string|null $StatusReason
 * @property int<1, max>|null $Version
 * @property string $RoleArn
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property \Aws\Api\DateTimeResult $UpdatedAt
 */
class GetModelMonitorConfigResponse extends Response
{
}
