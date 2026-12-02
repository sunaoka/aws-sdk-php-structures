<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEnvironments\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $environmentId
 * @property string $environmentName
 * @property string $environmentArn
 * @property 'CREATED' $status
 */
class EnvironmentSummary extends Shape
{
    /**
     * @param array{
     *     environmentId: string,
     *     environmentName: string,
     *     environmentArn: string,
     *     status: 'CREATED'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
