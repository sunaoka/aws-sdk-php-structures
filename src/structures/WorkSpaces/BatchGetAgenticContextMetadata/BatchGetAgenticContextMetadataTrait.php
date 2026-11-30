<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgenticContextMetadata;

trait BatchGetAgenticContextMetadataTrait
{
    /**
     * @param BatchGetAgenticContextMetadataRequest $args
     * @return BatchGetAgenticContextMetadataResponse
     */
    public function batchGetAgenticContextMetadata(BatchGetAgenticContextMetadataRequest $args)
    {
        $result = parent::batchGetAgenticContextMetadata($args->toArray());
        return new BatchGetAgenticContextMetadataResponse($result->toArray());
    }
}
