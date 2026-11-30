<?php

namespace Sunaoka\Aws\Structures\CredentialBroker\StartOAuthSession;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $credentialProviderArn
 * @property list<string>|null $scopes
 * @property string $sessionBindingUrl
 * @property list<string>|null $resources
 * @property list<string>|null $audiences
 * @property array<string, string>|null $customParameters
 * @property string|null $customState
 */
class StartOAuthSessionRequest extends Request
{
    /**
     * @param array{
     *     credentialProviderArn: string,
     *     scopes?: list<string>|null,
     *     sessionBindingUrl: string,
     *     resources?: list<string>|null,
     *     audiences?: list<string>|null,
     *     customParameters?: array<string, string>|null,
     *     customState?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
