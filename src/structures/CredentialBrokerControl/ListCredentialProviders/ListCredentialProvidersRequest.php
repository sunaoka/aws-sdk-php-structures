<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\ListCredentialProviders;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $credentialProviderPoolIdentifier
 * @property string|null $nameContains
 * @property list<'OAUTH'|'API_KEY'>|null $providerTypes
 * @property int<1, 20>|null $maxResults
 * @property string|null $nextToken
 */
class ListCredentialProvidersRequest extends Request
{
    /**
     * @param array{
     *     credentialProviderPoolIdentifier: string,
     *     nameContains?: string|null,
     *     providerTypes?: list<'OAUTH'|'API_KEY'>|null,
     *     maxResults?: int<1, 20>|null,
     *     nextToken?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
