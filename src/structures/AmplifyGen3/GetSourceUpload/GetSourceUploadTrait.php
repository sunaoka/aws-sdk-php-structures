<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetSourceUpload;

trait GetSourceUploadTrait
{
    /**
     * @param GetSourceUploadRequest $args
     * @return GetSourceUploadResponse
     */
    public function getSourceUpload(GetSourceUploadRequest $args)
    {
        $result = parent::getSourceUpload($args->toArray());
        return new GetSourceUploadResponse($result->toArray());
    }
}
