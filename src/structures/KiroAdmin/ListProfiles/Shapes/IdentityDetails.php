<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\ListProfiles\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SSOIdentityDetails|null $ssoIdentityDetails
 * @property ExternalIdentityDetails|null $externalIdentityDetails
 */
class IdentityDetails extends Shape
{
    /**
     * @param array{
     *     ssoIdentityDetails?: SSOIdentityDetails|null,
     *     externalIdentityDetails?: ExternalIdentityDetails|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
