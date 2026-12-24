<?php

namespace Sunaoka\Aws\Structures\CognitoIdentityProvider\ListManagedLoginBrandings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $ManagedLoginBrandingId
 * @property string|null $ManagedLoginBrandingName
 * @property string|null $UserPoolId
 * @property bool|null $UseCognitoProvidedValues
 * @property \Aws\Api\DateTimeResult|null $CreationDate
 * @property \Aws\Api\DateTimeResult|null $LastModifiedDate
 */
class ManagedLoginBrandingsDescriptionType extends Shape
{
    /**
     * @param array{
     *     ManagedLoginBrandingId?: string|null,
     *     ManagedLoginBrandingName?: string|null,
     *     UserPoolId?: string|null,
     *     UseCognitoProvidedValues?: bool|null,
     *     CreationDate?: \Aws\Api\DateTimeResult|null,
     *     LastModifiedDate?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
