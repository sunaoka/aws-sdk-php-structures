<?php

namespace Sunaoka\Aws\Structures\SageMaker\CreateModelMonitorConfig;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ModelMonitorConfigName
 * @property Shapes\MonitoringSource $MonitoringSource
 * @property Shapes\EvaluationConfig|null $EvaluationConfig
 * @property Shapes\ModelMonitorScheduleConfig $ScheduleConfig
 * @property string $RoleArn
 * @property list<Shapes\Tag>|null $Tags
 * @property string|null $ClientToken
 */
class CreateModelMonitorConfigRequest extends Request
{
    /**
     * @param array{
     *     ModelMonitorConfigName: string,
     *     MonitoringSource: Shapes\MonitoringSource,
     *     EvaluationConfig?: Shapes\EvaluationConfig|null,
     *     ScheduleConfig: Shapes\ModelMonitorScheduleConfig,
     *     RoleArn: string,
     *     Tags?: list<Shapes\Tag>|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
