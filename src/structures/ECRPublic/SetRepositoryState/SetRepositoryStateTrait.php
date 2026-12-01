<?php

namespace Sunaoka\Aws\Structures\ECRPublic\SetRepositoryState;

trait SetRepositoryStateTrait
{
    /**
     * @param SetRepositoryStateRequest $args
     * @return SetRepositoryStateResponse
     */
    public function setRepositoryState(SetRepositoryStateRequest $args)
    {
        $result = parent::setRepositoryState($args->toArray());
        return new SetRepositoryStateResponse($result->toArray());
    }
}
