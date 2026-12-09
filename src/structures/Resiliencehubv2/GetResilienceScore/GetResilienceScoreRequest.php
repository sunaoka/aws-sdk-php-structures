<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetResilienceScore;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $serviceArn
 * @property Shapes\ScoringSignals|null $signals
 * @property Shapes\ScoreThresholds|null $scoreThresholds
 */
class GetResilienceScoreRequest extends Request
{
    /**
     * @param array{
     *     serviceArn: string,
     *     signals?: Shapes\ScoringSignals|null,
     *     scoreThresholds?: Shapes\ScoreThresholds|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
