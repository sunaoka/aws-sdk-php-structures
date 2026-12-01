<?php

namespace Sunaoka\Aws\Structures\SageMaker\CreateProject\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property RepositoryConfig|null $RepositoryConfig
 * @property string|null $LeaderboardArn
 */
class ProjectConfig extends Shape
{
    /**
     * @param array{
     *     RepositoryConfig?: RepositoryConfig|null,
     *     LeaderboardArn?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
