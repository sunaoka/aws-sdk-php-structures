<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\PutScoringConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'ENABLED'|'DISABLED' $status
 * @property 'ACCOUNT'|'ORG_STANDARD' $scope
 * @property Shapes\ScoringSignals|null $signals
 * @property Shapes\ScoreThresholds|null $scoreThresholds
 */
class PutScoringConfigurationRequest extends Request
{
    /**
     * @param array{
     *     status: 'ENABLED'|'DISABLED',
     *     scope: 'ACCOUNT'|'ORG_STANDARD',
     *     signals?: Shapes\ScoringSignals|null,
     *     scoreThresholds?: Shapes\ScoreThresholds|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
