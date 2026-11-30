<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl;

class CredentialBrokerControlClient extends \Aws\CredentialBrokerControl\CredentialBrokerControlClient
{
    use CreateCredentialProvider\CreateCredentialProviderTrait;
    use CreateCredentialProviderPool\CreateCredentialProviderPoolTrait;
    use DeleteCredentialProvider\DeleteCredentialProviderTrait;
    use DeleteCredentialProviderPool\DeleteCredentialProviderPoolTrait;
    use GetCredentialProvider\GetCredentialProviderTrait;
    use GetCredentialProviderPool\GetCredentialProviderPoolTrait;
    use ListCredentialProviderPools\ListCredentialProviderPoolsTrait;
    use ListCredentialProviders\ListCredentialProvidersTrait;
    use ListTagsForResource\ListTagsForResourceTrait;
    use TagResource\TagResourceTrait;
    use UntagResource\UntagResourceTrait;
    use UpdateCredentialProvider\UpdateCredentialProviderTrait;
    use UpdateCredentialProviderPool\UpdateCredentialProviderPoolTrait;
}
