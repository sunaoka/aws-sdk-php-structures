<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListObservations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $name
 * @property 'SERVICE'|'RESOURCE'|'REMOTE_SERVICE' $nodeType
 * @property string $accountId
 * @property string|null $sourceAccountId
 * @property string $region
 * @property string $cloudProvider
 * @property string|null $nodeId
 */
class ObservationNode extends Shape
{
    /**
     * @param array{
     *     name: string,
     *     nodeType: 'SERVICE'|'RESOURCE'|'REMOTE_SERVICE',
     *     accountId: string,
     *     sourceAccountId?: string|null,
     *     region: string,
     *     cloudProvider: string,
     *     nodeId?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
