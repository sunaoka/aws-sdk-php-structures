<?php

namespace Sunaoka\Aws\Structures\CODAAccess\IssueGrantContext;

trait IssueGrantContextTrait
{
    /**
     * @param IssueGrantContextRequest $args
     * @return IssueGrantContextResponse
     */
    public function issueGrantContext(IssueGrantContextRequest $args)
    {
        $result = parent::issueGrantContext($args->toArray());
        return new IssueGrantContextResponse($result->toArray());
    }
}
