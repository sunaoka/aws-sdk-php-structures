<?php

namespace Sunaoka\Aws\Structures\Organizations\ResendOneTimePasscode;

trait ResendOneTimePasscodeTrait
{
    /**
     * @param ResendOneTimePasscodeRequest $args
     * @return ResendOneTimePasscodeResponse
     */
    public function resendOneTimePasscode(ResendOneTimePasscodeRequest $args)
    {
        $result = parent::resendOneTimePasscode($args->toArray());
        return new ResendOneTimePasscodeResponse($result->toArray());
    }
}
