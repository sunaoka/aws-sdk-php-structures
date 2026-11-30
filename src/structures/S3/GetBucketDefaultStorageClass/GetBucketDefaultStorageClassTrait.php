<?php

namespace Sunaoka\Aws\Structures\S3\GetBucketDefaultStorageClass;

trait GetBucketDefaultStorageClassTrait
{
    /**
     * @param GetBucketDefaultStorageClassRequest $args
     * @return GetBucketDefaultStorageClassResponse
     */
    public function getBucketDefaultStorageClass(GetBucketDefaultStorageClassRequest $args)
    {
        $result = parent::getBucketDefaultStorageClass($args->toArray());
        return new GetBucketDefaultStorageClassResponse($result->toArray());
    }
}
