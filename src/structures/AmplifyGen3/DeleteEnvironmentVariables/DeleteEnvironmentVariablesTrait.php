<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteEnvironmentVariables;

trait DeleteEnvironmentVariablesTrait
{
    /**
     * @param DeleteEnvironmentVariablesRequest $args
     * @return DeleteEnvironmentVariablesResponse
     */
    public function deleteEnvironmentVariables(DeleteEnvironmentVariablesRequest $args)
    {
        $result = parent::deleteEnvironmentVariables($args->toArray());
        return new DeleteEnvironmentVariablesResponse($result->toArray());
    }
}
