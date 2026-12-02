<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\UpdateExpressConfiguration;

trait UpdateExpressConfigurationTrait
{
    /**
     * @param UpdateExpressConfigurationRequest $args
     * @return UpdateExpressConfigurationResponse
     */
    public function updateExpressConfiguration(UpdateExpressConfigurationRequest $args)
    {
        $result = parent::updateExpressConfiguration($args->toArray());
        return new UpdateExpressConfigurationResponse($result->toArray());
    }
}
