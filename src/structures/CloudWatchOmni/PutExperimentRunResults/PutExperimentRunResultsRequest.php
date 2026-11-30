<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $experimentId
 * @property string $runId
 * @property string|null $clientToken
 * @property Shapes\ReportedRunInfo|null $run
 * @property list<Shapes\ExperimentCaseResult> $results
 */
class PutExperimentRunResultsRequest extends Request
{
    /**
     * @param array{
     *     experimentId: string,
     *     runId: string,
     *     clientToken?: string|null,
     *     run?: Shapes\ReportedRunInfo|null,
     *     results: list<Shapes\ExperimentCaseResult>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
