<?php

namespace Sunaoka\Aws\Structures\S3\PutBucketDefaultStorageClass;

trait PutBucketDefaultStorageClassTrait
{
    /**
     * @param PutBucketDefaultStorageClassRequest $args
     * @return void
     */
    public function putBucketDefaultStorageClass(PutBucketDefaultStorageClassRequest $args)
    {
        parent::putBucketDefaultStorageClass($args->toArray());
    }
}
