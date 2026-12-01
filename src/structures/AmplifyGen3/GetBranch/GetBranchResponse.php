<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetBranch;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property string $BranchName
 * @property string $BranchArn
 * @property string|null $GitBranchName
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property Shapes\BranchBackend|null $Backend
 * @property Shapes\RestoreSourceBranch|null $SourceBranch
 */
class GetBranchResponse extends Response
{
}
