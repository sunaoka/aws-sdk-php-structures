<?php

namespace Sunaoka\Aws\Structures\CODA\UpdateLinkedAccount;

trait UpdateLinkedAccountTrait
{
    /**
     * @param UpdateLinkedAccountRequest $args
     * @return UpdateLinkedAccountResponse
     */
    public function updateLinkedAccount(UpdateLinkedAccountRequest $args)
    {
        $result = parent::updateLinkedAccount($args->toArray());
        return new UpdateLinkedAccountResponse($result->toArray());
    }
}
