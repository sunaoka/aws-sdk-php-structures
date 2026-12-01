<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListBranches\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $BranchName
 * @property string $BranchArn
 * @property \Aws\Api\DateTimeResult $RestoreToTime
 */
class RestoreSourceBranch extends Shape
{
    /**
     * @param array{
     *     BranchName: string,
     *     BranchArn: string,
     *     RestoreToTime: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
