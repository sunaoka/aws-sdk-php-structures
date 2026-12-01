<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDeploymentsForEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $GitRef
 * @property string $RepositoryUrl
 * @property string|null $CommitId
 * @property string|null $CommitMessage
 * @property string|null $Author
 */
class DeploymentGitSource extends Shape
{
    /**
     * @param array{
     *     GitRef: string,
     *     RepositoryUrl: string,
     *     CommitId?: string|null,
     *     CommitMessage?: string|null,
     *     Author?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
