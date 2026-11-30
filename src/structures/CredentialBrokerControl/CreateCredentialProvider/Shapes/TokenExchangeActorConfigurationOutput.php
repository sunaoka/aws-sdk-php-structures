<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'NONE'|'M2M' $actorTokenContent
 * @property list<string>|null $actorTokenScopes
 */
class TokenExchangeActorConfigurationOutput extends Shape
{
    /**
     * @param array{
     *     actorTokenContent: 'NONE'|'M2M',
     *     actorTokenScopes?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
