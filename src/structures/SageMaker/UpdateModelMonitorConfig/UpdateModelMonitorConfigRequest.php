<?php

namespace Sunaoka\Aws\Structures\SageMaker\UpdateModelMonitorConfig;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ModelMonitorConfigNameOrArn
 * @property Shapes\EvaluationConfig|null $EvaluationConfig
 * @property Shapes\ModelMonitorScheduleConfig|null $ScheduleConfig
 * @property string|null $RoleArn
 * @property bool|null $Enabled
 * @property string|null $ClientToken
 */
class UpdateModelMonitorConfigRequest extends Request
{
    /**
     * @param array{
     *     ModelMonitorConfigNameOrArn: string,
     *     EvaluationConfig?: Shapes\EvaluationConfig|null,
     *     ScheduleConfig?: Shapes\ModelMonitorScheduleConfig|null,
     *     RoleArn?: string|null,
     *     Enabled?: bool|null,
     *     ClientToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
