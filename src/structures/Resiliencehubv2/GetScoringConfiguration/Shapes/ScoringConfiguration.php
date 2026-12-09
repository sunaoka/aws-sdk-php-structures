<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetScoringConfiguration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED' $status
 * @property 'ACCOUNT'|'ORG_STANDARD'|null $scope
 * @property 'SELF'|'ORG'|null $source
 * @property ScoringSignals|null $signals
 * @property ScoreThresholds|null $scoreThresholds
 * @property \Aws\Api\DateTimeResult|null $updatedAt
 */
class ScoringConfiguration extends Shape
{
    /**
     * @param array{
     *     status: 'ENABLED'|'DISABLED',
     *     scope?: 'ACCOUNT'|'ORG_STANDARD'|null,
     *     source?: 'SELF'|'ORG'|null,
     *     signals?: ScoringSignals|null,
     *     scoreThresholds?: ScoreThresholds|null,
     *     updatedAt?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
