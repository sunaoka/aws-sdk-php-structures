<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<string> $BranchMatchPatterns
 * @property list<'PUSH'|'PULL_REQUEST'|'FORK_PULL_REQUEST'>|null $DeploymentTriggerEvents
 */
class EnvironmentGitSourceRequest extends Shape
{
    /**
     * @param array{
     *     BranchMatchPatterns: list<string>,
     *     DeploymentTriggerEvents?: list<'PUSH'|'PULL_REQUEST'|'FORK_PULL_REQUEST'>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
