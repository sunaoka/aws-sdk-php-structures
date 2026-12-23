<?php

namespace Sunaoka\Aws\Structures\Account\GetMpaConfiguration;

trait GetMpaConfigurationTrait
{
    /**
     * @param GetMpaConfigurationRequest $args
     * @return GetMpaConfigurationResponse
     */
    public function getMpaConfiguration(GetMpaConfigurationRequest $args)
    {
        $result = parent::getMpaConfiguration($args->toArray());
        return new GetMpaConfigurationResponse($result->toArray());
    }
}
