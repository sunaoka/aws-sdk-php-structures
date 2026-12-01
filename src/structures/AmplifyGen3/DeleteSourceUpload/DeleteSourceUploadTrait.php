<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteSourceUpload;

trait DeleteSourceUploadTrait
{
    /**
     * @param DeleteSourceUploadRequest $args
     * @return void
     */
    public function deleteSourceUpload(DeleteSourceUploadRequest $args)
    {
        parent::deleteSourceUpload($args->toArray());
    }
}
