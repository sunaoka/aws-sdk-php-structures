<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\GetExperimentRun;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $experimentId
 * @property string $runId
 */
class GetExperimentRunRequest extends Request
{
    /**
     * @param array{
     *     experimentId: string,
     *     runId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
