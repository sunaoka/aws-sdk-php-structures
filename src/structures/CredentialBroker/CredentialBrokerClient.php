<?php

namespace Sunaoka\Aws\Structures\CredentialBroker;

class CredentialBrokerClient extends \Aws\CredentialBroker\CredentialBrokerClient
{
    use CompleteOAuthSessionBinding\CompleteOAuthSessionBindingTrait;
    use GetApiKey\GetApiKeyTrait;
    use GetOAuthToken\GetOAuthTokenTrait;
    use StartOAuthSession\StartOAuthSessionTrait;
}
