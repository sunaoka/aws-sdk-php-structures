<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property AppUpdateGitHubSourceRequest|null $GitHubSource
 * @property AppUpdateGitLabSourceRequest|null $GitLabSource
 * @property NoSource|null $NoSource
 */
class AppUpdateSourceConfigRequest extends Shape
{
    /**
     * @param array{
     *     GitHubSource?: AppUpdateGitHubSourceRequest|null,
     *     GitLabSource?: AppUpdateGitLabSourceRequest|null,
     *     NoSource?: NoSource|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
