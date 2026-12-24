<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\ListTermsAssociations;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $UserPoolId
 * @property string $TermsId
 * @property int<1, 60>|null $MaxResults
 * @property string|null $NextToken
 */
class ListTermsAssociationsRequest extends Request
{
    /**
     * @param array{
     *     UserPoolId: string,
     *     TermsId: string,
     *     MaxResults?: int<1, 60>|null,
     *     NextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
