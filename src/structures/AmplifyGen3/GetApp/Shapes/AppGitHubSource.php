<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $RepositoryUrl
 */
class AppGitHubSource extends Shape
{
    /**
     * @param array{RepositoryUrl: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
