<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\ListTermsAssociations;

trait ListTermsAssociationsTrait
{
    /**
     * @param ListTermsAssociationsRequest $args
     * @return ListTermsAssociationsResponse
     */
    public function listTermsAssociations(ListTermsAssociationsRequest $args)
    {
        $result = parent::listTermsAssociations($args->toArray());
        return new ListTermsAssociationsResponse($result->toArray());
    }
}
