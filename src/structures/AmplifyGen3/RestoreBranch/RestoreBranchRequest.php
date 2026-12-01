<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\RestoreBranch;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $BranchArn
 * @property \Aws\Api\DateTimeResult $RestoreToTime
 */
class RestoreBranchRequest extends Request
{
    /**
     * @param array{
     *     BranchArn: string,
     *     RestoreToTime: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
