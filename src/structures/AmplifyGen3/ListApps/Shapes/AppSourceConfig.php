<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListApps\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AppGitHubSource|null $GitHubSource
 * @property AppGitLabSource|null $GitLabSource
 */
class AppSourceConfig extends Shape
{
    /**
     * @param array{
     *     GitHubSource?: AppGitHubSource|null,
     *     GitLabSource?: AppGitLabSource|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
