<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\StopTestRun;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $testRunId
 * @property 'INITIALIZING'|'RUNNING'|'STOPPING'|'PASSED'|'FAILED'|'STOPPED'|'ERROR'|'FAILED_TO_COMPLETE' $status
 */
class StopTestRunResponse extends Response
{
}
