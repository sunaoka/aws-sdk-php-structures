<?php

namespace Sunaoka\Aws\Structures\CredentialBrokerControl\UpdateCredentialProvider\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property GithubOAuthConfigurationOutput|null $githubConfiguration
 * @property GoogleOAuthConfigurationOutput|null $googleConfiguration
 * @property CognitoOAuthConfigurationOutput|null $cognitoConfiguration
 * @property MicrosoftOAuthConfigurationOutput|null $microsoftConfiguration
 * @property AtlassianOAuthConfigurationOutput|null $atlassianConfiguration
 * @property OktaOAuthConfigurationOutput|null $oktaConfiguration
 * @property SlackOAuthConfigurationOutput|null $slackConfiguration
 * @property SalesforceOAuthConfigurationOutput|null $salesforceConfiguration
 * @property LinkedinOAuthConfigurationOutput|null $linkedinConfiguration
 * @property CustomOAuthConfigurationOutput|null $customConfiguration
 */
class OAuthVendorConfigurationOutput extends Shape
{
    /**
     * @param array{
     *     githubConfiguration?: GithubOAuthConfigurationOutput|null,
     *     googleConfiguration?: GoogleOAuthConfigurationOutput|null,
     *     cognitoConfiguration?: CognitoOAuthConfigurationOutput|null,
     *     microsoftConfiguration?: MicrosoftOAuthConfigurationOutput|null,
     *     atlassianConfiguration?: AtlassianOAuthConfigurationOutput|null,
     *     oktaConfiguration?: OktaOAuthConfigurationOutput|null,
     *     slackConfiguration?: SlackOAuthConfigurationOutput|null,
     *     salesforceConfiguration?: SalesforceOAuthConfigurationOutput|null,
     *     linkedinConfiguration?: LinkedinOAuthConfigurationOutput|null,
     *     customConfiguration?: CustomOAuthConfigurationOutput|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
