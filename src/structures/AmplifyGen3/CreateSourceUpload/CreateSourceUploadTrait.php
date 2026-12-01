<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateSourceUpload;

trait CreateSourceUploadTrait
{
    /**
     * @param CreateSourceUploadRequest $args
     * @return CreateSourceUploadResponse
     */
    public function createSourceUpload(CreateSourceUploadRequest $args)
    {
        $result = parent::createSourceUpload($args->toArray());
        return new CreateSourceUploadResponse($result->toArray());
    }
}
