<?php

namespace Sunaoka\Aws\Structures\Account\DeleteMpaConfiguration;

trait DeleteMpaConfigurationTrait
{
    /**
     * @param DeleteMpaConfigurationRequest $args
     * @return DeleteMpaConfigurationResponse
     */
    public function deleteMpaConfiguration(DeleteMpaConfigurationRequest $args)
    {
        $result = parent::deleteMpaConfiguration($args->toArray());
        return new DeleteMpaConfigurationResponse($result->toArray());
    }
}
