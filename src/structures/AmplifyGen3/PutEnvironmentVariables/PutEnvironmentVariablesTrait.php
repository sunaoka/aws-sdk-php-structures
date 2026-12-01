<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\PutEnvironmentVariables;

trait PutEnvironmentVariablesTrait
{
    /**
     * @param PutEnvironmentVariablesRequest $args
     * @return PutEnvironmentVariablesResponse
     */
    public function putEnvironmentVariables(PutEnvironmentVariablesRequest $args)
    {
        $result = parent::putEnvironmentVariables($args->toArray());
        return new PutEnvironmentVariablesResponse($result->toArray());
    }
}
