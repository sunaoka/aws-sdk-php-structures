<?php

namespace Sunaoka\Aws\Structures\SageMaker\SearchTrainingPlanOfferings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'UltraServer'|'Instance'|null $ReservedCapacityType
 * @property string|null $UltraServerType
 * @property int<1, max>|null $UltraServerCount
 * @property 'ml.p4d.24xlarge'|'ml.p5.48xlarge'|'ml.p5e.48xlarge'|'ml.p5en.48xlarge'|'ml.trn1.32xlarge'|'ml.trn2.48xlarge'|'ml.p6-b200.48xlarge'|'ml.p4de.24xlarge'|'ml.p6e-gb200.36xlarge'|'ml.p5.4xlarge'|'ml.p6-b300.48xlarge' $InstanceType
 * @property int<0, 256> $InstanceCount
 * @property string|null $AvailabilityZone
 * @property string|null $AvailabilityZoneId
 * @property int<0, 87600>|null $DurationHours
 * @property int<0, 59>|null $DurationMinutes
 * @property \Aws\Api\DateTimeResult|null $StartTime
 * @property \Aws\Api\DateTimeResult|null $EndTime
 * @property \Aws\Api\DateTimeResult|null $ExtensionStartTime
 * @property \Aws\Api\DateTimeResult|null $ExtensionEndTime
 */
class ReservedCapacityOffering extends Shape
{
    /**
     * @param array{
     *     ReservedCapacityType?: 'UltraServer'|'Instance'|null,
     *     UltraServerType?: string|null,
     *     UltraServerCount?: int<1, max>|null,
     *     InstanceType: 'ml.p4d.24xlarge'|'ml.p5.48xlarge'|'ml.p5e.48xlarge'|'ml.p5en.48xlarge'|'ml.trn1.32xlarge'|'ml.trn2.48xlarge'|'ml.p6-b200.48xlarge'|'ml.p4de.24xlarge'|'ml.p6e-gb200.36xlarge'|'ml.p5.4xlarge'|'ml.p6-b300.48xlarge',
     *     InstanceCount: int<0, 256>,
     *     AvailabilityZone?: string|null,
     *     AvailabilityZoneId?: string|null,
     *     DurationHours?: int<0, 87600>|null,
     *     DurationMinutes?: int<0, 59>|null,
     *     StartTime?: \Aws\Api\DateTimeResult|null,
     *     EndTime?: \Aws\Api\DateTimeResult|null,
     *     ExtensionStartTime?: \Aws\Api\DateTimeResult|null,
     *     ExtensionEndTime?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
