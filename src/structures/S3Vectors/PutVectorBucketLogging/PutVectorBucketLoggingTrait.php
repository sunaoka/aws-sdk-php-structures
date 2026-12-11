<?php

namespace Sunaoka\Aws\Structures\S3Vectors\PutVectorBucketLogging;

trait PutVectorBucketLoggingTrait
{
    /**
     * @param PutVectorBucketLoggingRequest $args
     * @return PutVectorBucketLoggingResponse
     */
    public function putVectorBucketLogging(PutVectorBucketLoggingRequest $args)
    {
        $result = parent::putVectorBucketLogging($args->toArray());
        return new PutVectorBucketLoggingResponse($result->toArray());
    }
}
