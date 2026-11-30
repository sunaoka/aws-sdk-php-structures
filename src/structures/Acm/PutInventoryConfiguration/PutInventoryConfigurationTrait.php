<?php

namespace Sunaoka\Aws\Structures\Acm\PutInventoryConfiguration;

trait PutInventoryConfigurationTrait
{
    /**
     * @param PutInventoryConfigurationRequest $args
     * @return PutInventoryConfigurationResponse
     */
    public function putInventoryConfiguration(PutInventoryConfigurationRequest $args)
    {
        $result = parent::putInventoryConfiguration($args->toArray());
        return new PutInventoryConfigurationResponse($result->toArray());
    }
}
