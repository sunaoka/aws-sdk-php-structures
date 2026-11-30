<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $issuer
 * @property string $tokenEndpoint
 * @property string|null $authorizationEndpoint
 */
class AuthorizationServerMetadata extends Shape
{
    /**
     * @param array{
     *     issuer: string,
     *     tokenEndpoint: string,
     *     authorizationEndpoint?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
