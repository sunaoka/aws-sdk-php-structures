<?php

namespace Sunaoka\Aws\Structures\BedrockAgentCoreControl\SynchronizeGatewayTargets\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property OAuthCredentialProvider|null $oauthCredentialProvider
 * @property ApiKeyCredentialProvider|null $apiKeyCredentialProvider
 * @property IamCredentialProvider|null $iamCredentialProvider
 * @property SvidCredentialProvider|null $svidCredentialProvider
 */
class CredentialProvider extends Shape
{
    /**
     * @param array{
     *     oauthCredentialProvider?: OAuthCredentialProvider|null,
     *     apiKeyCredentialProvider?: ApiKeyCredentialProvider|null,
     *     iamCredentialProvider?: IamCredentialProvider|null,
     *     svidCredentialProvider?: SvidCredentialProvider|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
