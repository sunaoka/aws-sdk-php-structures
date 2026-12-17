<?php

namespace Sunaoka\Aws\Structures\SesV2\GetHealth\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Title
 * @property int<0, 100> $Points
 * @property list<string> $RecommendationIds
 */
class HealthIssue extends Shape
{
    /**
     * @param array{
     *     Title: string,
     *     Points: int<0, 100>,
     *     RecommendationIds: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
