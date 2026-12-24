<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\ListManagedLoginBrandingAssociations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $UserPoolId
 * @property string $ManagedLoginBrandingId
 * @property int<1, 60>|null $MaxResults
 * @property string|null $NextToken
 */
class ListManagedLoginBrandingAssociationsRequest extends Request
{
    /**
     * @param array{
     *     UserPoolId: string,
     *     ManagedLoginBrandingId: string,
     *     MaxResults?: int<1, 60>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
