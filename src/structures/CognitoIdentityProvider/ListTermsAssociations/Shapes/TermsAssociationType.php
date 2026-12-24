<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\ListTermsAssociations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $UserPoolId
 * @property string $TermsId
 * @property string $ClientId
 * @property \Aws\Api\DateTimeResult $CreationDate
 */
class TermsAssociationType extends Shape
{
    /**
     * @param array{
     *     UserPoolId: string,
     *     TermsId: string,
     *     ClientId: string,
     *     CreationDate: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
