<?php

namespace Sunaoka\Aws\Structures\Appstream\UpdateStack;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $DisplayName
 * @property string|null $Description
 * @property string $Name
 * @property list<Shapes\StorageConnector>|null $StorageConnectors
 * @property bool|null $DeleteStorageConnectors
 * @property string|null $RedirectURL
 * @property string|null $FeedbackURL
 * @property list<'STORAGE_CONNECTORS'|'STORAGE_CONNECTOR_HOMEFOLDERS'|'STORAGE_CONNECTOR_GOOGLE_DRIVE'|'STORAGE_CONNECTOR_ONE_DRIVE'|'REDIRECT_URL'|'FEEDBACK_URL'|'THEME_NAME'|'USER_SETTINGS'|'EMBED_HOST_DOMAINS'|'IAM_ROLE_ARN'|'ACCESS_ENDPOINTS'|'STREAMING_EXPERIENCE_SETTINGS'|'CONTENT_REDIRECTION'|'WEB_AUTHN_REDIRECTION'|'AGENT_ACCESS_CONFIG'|'AGENT_ACCESS_CONFIG_KMS_KEY_ARN'|'STORAGE_CONNECTOR_AUTHENTICATION'|'NETWORK_OPTIMIZER_CONFIGURATION'>|null $AttributesToDelete
 * @property list<Shapes\UserSetting>|null $UserSettings
 * @property Shapes\ApplicationSettings|null $ApplicationSettings
 * @property list<Shapes\AccessEndpoint>|null $AccessEndpoints
 * @property list<string>|null $EmbedHostDomains
 * @property Shapes\StreamingExperienceSettings|null $StreamingExperienceSettings
 * @property Shapes\ContentRedirection|null $ContentRedirection
 * @property Shapes\WebAuthnRedirection|null $WebAuthnRedirection
 * @property Shapes\AgentAccessConfigForUpdate|null $AgentAccessConfig
 * @property 'FORCE_REAUTHENTICATION'|'REUSE_CREDENTIALS'|null $StorageConnectorAuthentication
 * @property Shapes\NetworkOptimizerConfiguration|null $NetworkOptimizerConfiguration
 */
class UpdateStackRequest extends Request
{
    /**
     * @param array{
     *     DisplayName?: string|null,
     *     Description?: string|null,
     *     Name: string,
     *     StorageConnectors?: list<Shapes\StorageConnector>|null,
     *     DeleteStorageConnectors?: bool|null,
     *     RedirectURL?: string|null,
     *     FeedbackURL?: string|null,
     *     AttributesToDelete?: list<'STORAGE_CONNECTORS'|'STORAGE_CONNECTOR_HOMEFOLDERS'|'STORAGE_CONNECTOR_GOOGLE_DRIVE'|'STORAGE_CONNECTOR_ONE_DRIVE'|'REDIRECT_URL'|'FEEDBACK_URL'|'THEME_NAME'|'USER_SETTINGS'|'EMBED_HOST_DOMAINS'|'IAM_ROLE_ARN'|'ACCESS_ENDPOINTS'|'STREAMING_EXPERIENCE_SETTINGS'|'CONTENT_REDIRECTION'|'WEB_AUTHN_REDIRECTION'|'AGENT_ACCESS_CONFIG'|'AGENT_ACCESS_CONFIG_KMS_KEY_ARN'|'STORAGE_CONNECTOR_AUTHENTICATION'|'NETWORK_OPTIMIZER_CONFIGURATION'>|null,
     *     UserSettings?: list<Shapes\UserSetting>|null,
     *     ApplicationSettings?: Shapes\ApplicationSettings|null,
     *     AccessEndpoints?: list<Shapes\AccessEndpoint>|null,
     *     EmbedHostDomains?: list<string>|null,
     *     StreamingExperienceSettings?: Shapes\StreamingExperienceSettings|null,
     *     ContentRedirection?: Shapes\ContentRedirection|null,
     *     WebAuthnRedirection?: Shapes\WebAuthnRedirection|null,
     *     AgentAccessConfig?: Shapes\AgentAccessConfigForUpdate|null,
     *     StorageConnectorAuthentication?: 'FORCE_REAUTHENTICATION'|'REUSE_CREDENTIALS'|null,
     *     NetworkOptimizerConfiguration?: Shapes\NetworkOptimizerConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
