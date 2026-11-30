<?php

namespace Sunaoka\Aws\Structures\Glue\CreateSession\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Id
 * @property \Aws\Api\DateTimeResult|null $CreatedOn
 * @property 'PROVISIONING'|'READY'|'FAILED'|'TIMEOUT'|'STOPPING'|'STOPPED'|null $Status
 * @property string|null $ErrorMessage
 * @property string|null $Description
 * @property string|null $Role
 * @property SessionCommand|null $Command
 * @property array<string, string>|null $DefaultArguments
 * @property ConnectionsList|null $Connections
 * @property double|null $Progress
 * @property double|null $MaxCapacity
 * @property string|null $SecurityConfiguration
 * @property string|null $GlueVersion
 * @property int|null $NumberOfWorkers
 * @property 'Standard'|'G.1X'|'G.2X'|'G.4X'|'G.8X'|'G.025X'|'Z.2X'|'G.12X'|'G.16X'|'R.1X'|'R.2X'|'R.4X'|'R.8X'|'G.1X.GRAVITON'|'G.2X.GRAVITON'|'G.4X.GRAVITON'|'G.8X.GRAVITON'|'G.12X.GRAVITON'|'G.16X.GRAVITON'|'R.1X.GRAVITON'|'R.2X.GRAVITON'|'R.4X.GRAVITON'|'R.8X.GRAVITON'|null $WorkerType
 * @property \Aws\Api\DateTimeResult|null $CompletedOn
 * @property double|null $ExecutionTime
 * @property double|null $DPUSeconds
 * @property int|null $IdleTimeout
 * @property string|null $ProfileName
 * @property 'LIVY'|'SPARK_CONNECT'|null $SessionType
 */
class Session extends Shape
{
    /**
     * @param array{
     *     Id?: string|null,
     *     CreatedOn?: \Aws\Api\DateTimeResult|null,
     *     Status?: 'PROVISIONING'|'READY'|'FAILED'|'TIMEOUT'|'STOPPING'|'STOPPED'|null,
     *     ErrorMessage?: string|null,
     *     Description?: string|null,
     *     Role?: string|null,
     *     Command?: SessionCommand|null,
     *     DefaultArguments?: array<string, string>|null,
     *     Connections?: ConnectionsList|null,
     *     Progress?: double|null,
     *     MaxCapacity?: double|null,
     *     SecurityConfiguration?: string|null,
     *     GlueVersion?: string|null,
     *     NumberOfWorkers?: int|null,
     *     WorkerType?: 'Standard'|'G.1X'|'G.2X'|'G.4X'|'G.8X'|'G.025X'|'Z.2X'|'G.12X'|'G.16X'|'R.1X'|'R.2X'|'R.4X'|'R.8X'|'G.1X.GRAVITON'|'G.2X.GRAVITON'|'G.4X.GRAVITON'|'G.8X.GRAVITON'|'G.12X.GRAVITON'|'G.16X.GRAVITON'|'R.1X.GRAVITON'|'R.2X.GRAVITON'|'R.4X.GRAVITON'|'R.8X.GRAVITON'|null,
     *     CompletedOn?: \Aws\Api\DateTimeResult|null,
     *     ExecutionTime?: double|null,
     *     DPUSeconds?: double|null,
     *     IdleTimeout?: int|null,
     *     ProfileName?: string|null,
     *     SessionType?: 'LIVY'|'SPARK_CONNECT'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
