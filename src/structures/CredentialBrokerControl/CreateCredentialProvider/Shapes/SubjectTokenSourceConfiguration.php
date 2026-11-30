<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Unit|null $iamIdentityCenter
 * @property string|null $credentialProvider
 * @property CredentialBrokerSelfSubjectTokenSource|null $credentialProviderSelf
 */
class SubjectTokenSourceConfiguration extends Shape
{
    /**
     * @param array{
     *     iamIdentityCenter?: Unit|null,
     *     credentialProvider?: string|null,
     *     credentialProviderSelf?: CredentialBrokerSelfSubjectTokenSource|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
