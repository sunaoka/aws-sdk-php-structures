<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'SDK'|'CUSTOM' $kind
 * @property string $name
 * @property string|null $version
 * @property string|null $externalId
 */
class ExperimentProducer extends Shape
{
    /**
     * @param array{
     *     kind: 'SDK'|'CUSTOM',
     *     name: string,
     *     version?: string|null,
     *     externalId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
