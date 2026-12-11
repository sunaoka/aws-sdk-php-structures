<?php

namespace Sunaoka\Aws\Structures\S3Vectors\GetVectorBucketLogging;

trait GetVectorBucketLoggingTrait
{
    /**
     * @param GetVectorBucketLoggingRequest $args
     * @return GetVectorBucketLoggingResponse
     */
    public function getVectorBucketLogging(GetVectorBucketLoggingRequest $args)
    {
        $result = parent::getVectorBucketLogging($args->toArray());
        return new GetVectorBucketLoggingResponse($result->toArray());
    }
}
