<?php

namespace Sunaoka\Aws\Structures\S3Files\CreateMountSession;

trait CreateMountSessionTrait
{
    /**
     * @param CreateMountSessionRequest $args
     * @return CreateMountSessionResponse
     */
    public function createMountSession(CreateMountSessionRequest $args)
    {
        $result = parent::createMountSession($args->toArray());
        return new CreateMountSessionResponse($result->toArray());
    }
}
