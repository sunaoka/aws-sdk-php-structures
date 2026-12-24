<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\AssociateManagedLoginBranding;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $UserPoolId
 * @property string $ManagedLoginBrandingId
 * @property string $ClientId
 */
class AssociateManagedLoginBrandingRequest extends Request
{
    /**
     * @param array{
     *     UserPoolId: string,
     *     ManagedLoginBrandingId: string,
     *     ClientId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
