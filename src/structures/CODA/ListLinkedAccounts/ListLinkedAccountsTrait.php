<?php

namespace Sunaoka\Aws\Structures\CODA\ListLinkedAccounts;

trait ListLinkedAccountsTrait
{
    /**
     * @param ListLinkedAccountsRequest $args
     * @return ListLinkedAccountsResponse
     */
    public function listLinkedAccounts(ListLinkedAccountsRequest $args)
    {
        $result = parent::listLinkedAccounts($args->toArray());
        return new ListLinkedAccountsResponse($result->toArray());
    }
}
