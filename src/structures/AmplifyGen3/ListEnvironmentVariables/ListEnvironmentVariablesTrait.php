<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListEnvironmentVariables;

trait ListEnvironmentVariablesTrait
{
    /**
     * @param ListEnvironmentVariablesRequest $args
     * @return ListEnvironmentVariablesResponse
     */
    public function listEnvironmentVariables(ListEnvironmentVariablesRequest $args)
    {
        $result = parent::listEnvironmentVariables($args->toArray());
        return new ListEnvironmentVariablesResponse($result->toArray());
    }
}
