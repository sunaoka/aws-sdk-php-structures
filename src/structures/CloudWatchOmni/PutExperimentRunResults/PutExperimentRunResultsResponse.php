<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutExperimentRunResults;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $experimentId
 * @property string $runId
 * @property list<Shapes\CaseWriteResult> $caseWrites
 * @property bool $runCreated
 */
class PutExperimentRunResultsResponse extends Response
{
}
