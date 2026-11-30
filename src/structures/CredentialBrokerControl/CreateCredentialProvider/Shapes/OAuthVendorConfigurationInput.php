<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\CreateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property GithubOAuthConfigurationInput|null $githubConfiguration
 * @property GoogleOAuthConfigurationInput|null $googleConfiguration
 * @property CognitoOAuthConfigurationInput|null $cognitoConfiguration
 * @property MicrosoftOAuthConfigurationInput|null $microsoftConfiguration
 * @property AtlassianOAuthConfigurationInput|null $atlassianConfiguration
 * @property OktaOAuthConfigurationInput|null $oktaConfiguration
 * @property SlackOAuthConfigurationInput|null $slackConfiguration
 * @property SalesforceOAuthConfigurationInput|null $salesforceConfiguration
 * @property LinkedinOAuthConfigurationInput|null $linkedinConfiguration
 * @property CustomOAuthConfigurationInput|null $customConfiguration
 */
class OAuthVendorConfigurationInput extends Shape
{
    /**
     * @param array{
     *     githubConfiguration?: GithubOAuthConfigurationInput|null,
     *     googleConfiguration?: GoogleOAuthConfigurationInput|null,
     *     cognitoConfiguration?: CognitoOAuthConfigurationInput|null,
     *     microsoftConfiguration?: MicrosoftOAuthConfigurationInput|null,
     *     atlassianConfiguration?: AtlassianOAuthConfigurationInput|null,
     *     oktaConfiguration?: OktaOAuthConfigurationInput|null,
     *     slackConfiguration?: SlackOAuthConfigurationInput|null,
     *     salesforceConfiguration?: SalesforceOAuthConfigurationInput|null,
     *     linkedinConfiguration?: LinkedinOAuthConfigurationInput|null,
     *     customConfiguration?: CustomOAuthConfigurationInput|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
