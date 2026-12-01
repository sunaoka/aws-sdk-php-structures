<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\AcceptForkPullRequestDeployment;

trait AcceptForkPullRequestDeploymentTrait
{
    /**
     * @param AcceptForkPullRequestDeploymentRequest $args
     * @return AcceptForkPullRequestDeploymentResponse
     */
    public function acceptForkPullRequestDeployment(AcceptForkPullRequestDeploymentRequest $args)
    {
        $result = parent::acceptForkPullRequestDeployment($args->toArray());
        return new AcceptForkPullRequestDeploymentResponse($result->toArray());
    }
}
