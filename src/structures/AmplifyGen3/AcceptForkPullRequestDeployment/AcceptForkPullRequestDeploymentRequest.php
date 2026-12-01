<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\AcceptForkPullRequestDeployment;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property string $CommitSha
 * @property string|null $PullRequestNumber
 */
class AcceptForkPullRequestDeploymentRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     CommitSha: string,
     *     PullRequestNumber?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
