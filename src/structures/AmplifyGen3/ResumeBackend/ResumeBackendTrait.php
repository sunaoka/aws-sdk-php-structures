<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ResumeBackend;

trait ResumeBackendTrait
{
    /**
     * @param ResumeBackendRequest $args
     * @return ResumeBackendResponse
     */
    public function resumeBackend(ResumeBackendRequest $args)
    {
        $result = parent::resumeBackend($args->toArray());
        return new ResumeBackendResponse($result->toArray());
    }
}
