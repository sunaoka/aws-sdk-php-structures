<?php

namespace Sunaoka\Aws\Structures\Assurance\ListProjects\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $project
 */
class ProjectSummary extends Shape
{
    /**
     * @param array{project: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
