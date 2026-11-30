<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SubjectTokenSourceConfiguration $subjectTokenSource
 * @property TokenExchangeActorConfigurationOutput|null $tokenExchangeActorConfiguration
 * @property TokenExchangeRequesterConfigurationOutput|null $tokenExchangeRequesterConfiguration
 */
class OnBehalfOfTokenExchangeConfigurationOutput extends Shape
{
    /**
     * @param array{
     *     subjectTokenSource: SubjectTokenSourceConfiguration,
     *     tokenExchangeActorConfiguration?: TokenExchangeActorConfigurationOutput|null,
     *     tokenExchangeRequesterConfiguration?: TokenExchangeRequesterConfigurationOutput|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
