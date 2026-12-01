<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListBranches\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $BranchName
 * @property string $BranchArn
 * @property string|null $GitBranchName
 * @property \Aws\Api\DateTimeResult $CreatedAt
 * @property RestoreSourceBranch|null $SourceBranch
 */
class BranchSummary extends Shape
{
    /**
     * @param array{
     *     BranchName: string,
     *     BranchArn: string,
     *     GitBranchName?: string|null,
     *     CreatedAt: \Aws\Api\DateTimeResult,
     *     SourceBranch?: RestoreSourceBranch|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
