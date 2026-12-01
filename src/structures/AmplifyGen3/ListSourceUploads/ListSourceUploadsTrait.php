<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListSourceUploads;

trait ListSourceUploadsTrait
{
    /**
     * @param ListSourceUploadsRequest $args
     * @return ListSourceUploadsResponse
     */
    public function listSourceUploads(ListSourceUploadsRequest $args)
    {
        $result = parent::listSourceUploads($args->toArray());
        return new ListSourceUploadsResponse($result->toArray());
    }
}
