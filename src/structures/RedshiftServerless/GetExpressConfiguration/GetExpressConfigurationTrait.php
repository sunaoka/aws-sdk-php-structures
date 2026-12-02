<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\GetExpressConfiguration;

trait GetExpressConfigurationTrait
{
    /**
     * @param GetExpressConfigurationRequest $args
     * @return GetExpressConfigurationResponse
     */
    public function getExpressConfiguration(GetExpressConfigurationRequest $args)
    {
        $result = parent::getExpressConfiguration($args->toArray());
        return new GetExpressConfigurationResponse($result->toArray());
    }
}
