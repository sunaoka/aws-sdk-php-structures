<?php

namespace Sunaoka\Aws\Structures\CODA\GetLinkedAccount;

trait GetLinkedAccountTrait
{
    /**
     * @param GetLinkedAccountRequest $args
     * @return GetLinkedAccountResponse
     */
    public function getLinkedAccount(GetLinkedAccountRequest $args)
    {
        $result = parent::getLinkedAccount($args->toArray());
        return new GetLinkedAccountResponse($result->toArray());
    }
}
