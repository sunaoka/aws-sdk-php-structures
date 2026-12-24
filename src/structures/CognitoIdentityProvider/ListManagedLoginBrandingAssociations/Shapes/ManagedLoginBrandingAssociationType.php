<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\ListManagedLoginBrandingAssociations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $UserPoolId
 * @property string $ManagedLoginBrandingId
 * @property string $ClientId
 * @property \Aws\Api\DateTimeResult $CreationDate
 */
class ManagedLoginBrandingAssociationType extends Shape
{
    /**
     * @param array{
     *     UserPoolId: string,
     *     ManagedLoginBrandingId: string,
     *     ClientId: string,
     *     CreationDate: \Aws\Api\DateTimeResult
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
