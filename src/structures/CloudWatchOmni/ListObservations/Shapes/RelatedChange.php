<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListObservations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $changeId
 * @property \Aws\Api\DateTimeResult $changedAt
 * @property 'DEPLOY'|'CONFIG_CHANGE' $type
 * @property string $source
 * @property string $summary
 * @property ObservationNode $node
 */
class RelatedChange extends Shape
{
    /**
     * @param array{
     *     changeId: string,
     *     changedAt: \Aws\Api\DateTimeResult,
     *     type: 'DEPLOY'|'CONFIG_CHANGE',
     *     source: string,
     *     summary: string,
     *     node: ObservationNode
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
