<?php

namespace Sunaoka\Aws\Structures\Efs\CreateMountSession;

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
