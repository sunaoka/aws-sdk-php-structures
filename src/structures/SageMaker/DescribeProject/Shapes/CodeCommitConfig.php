<?php

namespace Sunaoka\Aws\Structures\SageMaker\DescribeProject\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $RepositoryName
 */
class CodeCommitConfig extends Shape
{
    /**
     * @param array{RepositoryName: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
