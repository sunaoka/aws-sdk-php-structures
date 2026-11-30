<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $discoveryUrl
 * @property AuthorizationServerMetadata|null $authorizationServerMetadata
 */
class OAuthDiscovery extends Shape
{
    /**
     * @param array{
     *     discoveryUrl?: string|null,
     *     authorizationServerMetadata?: AuthorizationServerMetadata|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
