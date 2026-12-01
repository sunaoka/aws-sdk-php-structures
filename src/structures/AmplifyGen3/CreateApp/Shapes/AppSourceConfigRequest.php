<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AppGitHubSourceRequest|null $GitHubSource
 * @property AppGitLabSourceRequest|null $GitLabSource
 */
class AppSourceConfigRequest extends Shape
{
    /**
     * @param array{
     *     GitHubSource?: AppGitHubSourceRequest|null,
     *     GitLabSource?: AppGitLabSourceRequest|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
