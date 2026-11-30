<?php

namespace Sunaoka\Aws\Structures\S3Tables\PutStorageLensConfiguration;

trait PutStorageLensConfigurationTrait
{
    /**
     * @param PutStorageLensConfigurationRequest $args
     * @return PutStorageLensConfigurationResponse
     */
    public function putStorageLensConfiguration(PutStorageLensConfigurationRequest $args)
    {
        $result = parent::putStorageLensConfiguration($args->toArray());
        return new PutStorageLensConfigurationResponse($result->toArray());
    }
}
