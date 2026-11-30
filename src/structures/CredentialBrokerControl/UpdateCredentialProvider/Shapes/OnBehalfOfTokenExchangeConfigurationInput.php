<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SubjectTokenSourceConfiguration $subjectTokenSource
 * @property TokenExchangeActorConfigurationInput|null $tokenExchangeActorConfiguration
 * @property TokenExchangeRequesterConfigurationInput|null $tokenExchangeRequesterConfiguration
 */
class OnBehalfOfTokenExchangeConfigurationInput extends Shape
{
    /**
     * @param array{
     *     subjectTokenSource: SubjectTokenSourceConfiguration,
     *     tokenExchangeActorConfiguration?: TokenExchangeActorConfigurationInput|null,
     *     tokenExchangeRequesterConfiguration?: TokenExchangeRequesterConfigurationInput|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
