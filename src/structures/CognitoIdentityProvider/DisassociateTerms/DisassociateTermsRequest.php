<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\DisassociateTerms;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $UserPoolId
 * @property string $TermsId
 * @property string $ClientId
 */
class DisassociateTermsRequest extends Request
{
    /**
     * @param array{
     *     UserPoolId: string,
     *     TermsId: string,
     *     ClientId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
