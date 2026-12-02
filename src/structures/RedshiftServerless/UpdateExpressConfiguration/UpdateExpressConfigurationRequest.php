<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateExpressConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<Shapes\ConfigParameter>|null $configParameters
 * @property int|null $maxCapacity
 * @property Shapes\LoggingConfiguration|null $loggingConfiguration
 */
class UpdateExpressConfigurationRequest extends Request
{
    /**
     * @param array{
     *     configParameters?: list<Shapes\ConfigParameter>|null,
     *     maxCapacity?: int|null,
     *     loggingConfiguration?: Shapes\LoggingConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
