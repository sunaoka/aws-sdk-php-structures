<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDomainAssociationsForAccount;

trait ListDomainAssociationsForAccountTrait
{
    /**
     * @param ListDomainAssociationsForAccountRequest $args
     * @return ListDomainAssociationsForAccountResponse
     */
    public function listDomainAssociationsForAccount(ListDomainAssociationsForAccountRequest $args)
    {
        $result = parent::listDomainAssociationsForAccount($args->toArray());
        return new ListDomainAssociationsForAccountResponse($result->toArray());
    }
}
