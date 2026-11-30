<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\StopExperimentRun;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $experimentId
 * @property string $runId
 * @property string|null $detail
 */
class StopExperimentRunRequest extends Request
{
    /**
     * @param array{
     *     experimentId: string,
     *     runId: string,
     *     detail?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
