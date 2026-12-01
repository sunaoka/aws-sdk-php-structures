<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeProject\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CodeCommitConfig|null $CodeCommitConfig
 */
class RepositoryConfig extends Shape
{
    /**
     * @param array{CodeCommitConfig?: CodeCommitConfig|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
