<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\DisassociateManagedLoginBranding;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $UserPoolId
 * @property string $ManagedLoginBrandingId
 * @property string $ClientId
 */
class DisassociateManagedLoginBrandingRequest extends Request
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
