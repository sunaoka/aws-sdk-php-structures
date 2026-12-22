<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DescribeWorkspaceSnapshots\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<WorkSpaceApplicationSummary>|null $RemovedApplications
 */
class InstalledApplicationsDifference extends Shape
{
    /**
     * @param array{RemovedApplications?: list<WorkSpaceApplicationSummary>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
