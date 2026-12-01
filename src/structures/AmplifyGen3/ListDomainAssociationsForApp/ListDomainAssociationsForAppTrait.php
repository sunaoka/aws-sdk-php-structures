<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListDomainAssociationsForApp;

trait ListDomainAssociationsForAppTrait
{
    /**
     * @param ListDomainAssociationsForAppRequest $args
     * @return ListDomainAssociationsForAppResponse
     */
    public function listDomainAssociationsForApp(ListDomainAssociationsForAppRequest $args)
    {
        $result = parent::listDomainAssociationsForApp($args->toArray());
        return new ListDomainAssociationsForAppResponse($result->toArray());
    }
}
