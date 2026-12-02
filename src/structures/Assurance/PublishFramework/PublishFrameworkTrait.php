<?php

namespace Sunaoka\Aws\Structures\Assurance\PublishFramework;

trait PublishFrameworkTrait
{
    /**
     * @param PublishFrameworkRequest $args
     * @return PublishFrameworkResponse
     */
    public function publishFramework(PublishFrameworkRequest $args)
    {
        $result = parent::publishFramework($args->toArray());
        return new PublishFrameworkResponse($result->toArray());
    }
}
