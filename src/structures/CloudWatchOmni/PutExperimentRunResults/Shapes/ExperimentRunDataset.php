<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'AGENTCORE'|'FILE'|'OTHER' $source
 * @property string|null $id
 * @property string|null $name
 * @property string|null $version
 * @property int<1, 100000>|null $caseCount
 * @property string|null $contentHash
 */
class ExperimentRunDataset extends Shape
{
    /**
     * @param array{
     *     source: 'AGENTCORE'|'FILE'|'OTHER',
     *     id?: string|null,
     *     name?: string|null,
     *     version?: string|null,
     *     caseCount?: int<1, 100000>|null,
     *     contentHash?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
