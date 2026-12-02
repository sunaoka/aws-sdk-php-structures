<?php

namespace Sunaoka\Aws\Structures\Sts\IssueWorkloadIdentityContext;

trait IssueWorkloadIdentityContextTrait
{
    /**
     * @param IssueWorkloadIdentityContextRequest $args
     * @return IssueWorkloadIdentityContextResponse
     */
    public function issueWorkloadIdentityContext(IssueWorkloadIdentityContextRequest $args)
    {
        $result = parent::issueWorkloadIdentityContext($args->toArray());
        return new IssueWorkloadIdentityContextResponse($result->toArray());
    }
}
