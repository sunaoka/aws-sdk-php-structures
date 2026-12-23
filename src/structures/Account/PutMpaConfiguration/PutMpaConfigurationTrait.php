<?php

namespace Sunaoka\Aws\Structures\Account\PutMpaConfiguration;

trait PutMpaConfigurationTrait
{
    /**
     * @param PutMpaConfigurationRequest $args
     * @return PutMpaConfigurationResponse
     */
    public function putMpaConfiguration(PutMpaConfigurationRequest $args)
    {
        $result = parent::putMpaConfiguration($args->toArray());
        return new PutMpaConfigurationResponse($result->toArray());
    }
}
