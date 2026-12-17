<?php

namespace Sunaoka\Aws\Structures\SesV2\ListRecommendationEvents\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $EventId
 * @property 'EVIDENCE'|'ACTION'|'OUTCOME' $Type
 * @property \Aws\Api\DateTimeResult $Timestamp
 * @property string $Description
 * @property array<string, list<string>>|null $Metadata
 */
class RecommendationEvent extends Shape
{
    /**
     * @param array{
     *     EventId: string,
     *     Type: 'EVIDENCE'|'ACTION'|'OUTCOME',
     *     Timestamp: \Aws\Api\DateTimeResult,
     *     Description: string,
     *     Metadata?: array<string, list<string>>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
