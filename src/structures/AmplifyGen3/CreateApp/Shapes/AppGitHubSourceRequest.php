<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $RepositoryUrl
 * @property string $ProductionBranch
 */
class AppGitHubSourceRequest extends Shape
{
    /**
     * @param array{
     *     RepositoryUrl: string,
     *     ProductionBranch: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
