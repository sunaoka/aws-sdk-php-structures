<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeProject\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property RepositoryConfig|null $RepositoryConfig
 * @property string|null $RepositoryUrl
 * @property string|null $LeaderboardArn
 * @property string|null $StatusMessage
 */
class ProjectConfigDetails extends Shape
{
    /**
     * @param array{
     *     RepositoryConfig?: RepositoryConfig|null,
     *     RepositoryUrl?: string|null,
     *     LeaderboardArn?: string|null,
     *     StatusMessage?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
