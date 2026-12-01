<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $RepositoryUrl
 * @property string $Owner
 */
class AppUpdateGitLabSourceRequest extends Shape
{
    /**
     * @param array{
     *     RepositoryUrl: string,
     *     Owner: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
