<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateExpressConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $workgroupArn
 * @property string|null $workgroupName
 * @property list<ConfigParameter>|null $configParameters
 * @property int|null $maxCapacity
 * @property Endpoint|null $endpoint
 * @property string|null $dbName
 * @property LoggingConfigurationStatus|null $loggingConfiguration
 */
class ExpressConfiguration extends Shape
{
    /**
     * @param array{
     *     workgroupArn?: string|null,
     *     workgroupName?: string|null,
     *     configParameters?: list<ConfigParameter>|null,
     *     maxCapacity?: int|null,
     *     endpoint?: Endpoint|null,
     *     dbName?: string|null,
     *     loggingConfiguration?: LoggingConfigurationStatus|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
