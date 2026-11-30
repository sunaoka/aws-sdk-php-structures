<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\UpdateAgenticConnectorActivationStatus\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Id
 * @property string $Name
 * @property string|null $Description
 * @property 'HOSTED'|'LOCAL' $ServerType
 * @property string|null $Url
 * @property string|null $Command
 * @property list<string>|null $Args
 * @property 'OAUTH'|'API_KEY'|'NONE' $AuthType
 * @property AgenticConnectorOAuthConfig|null $OAuthConfig
 * @property string|null $ApiKeySecretArn
 * @property list<string>|null $AllowedTools
 * @property list<string>|null $BlockedTools
 * @property \Aws\Api\DateTimeResult|null $CreatedAt
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 * @property 'ACTIVATED'|'DEACTIVATED'|'PENDING'|'PENDING_DELETE'|'ACTIVATION_ERROR'|'DEACTIVATION_ERROR' $ActivationStatus
 */
class AgenticConnector extends Shape
{
    /**
     * @param array{
     *     Id: string,
     *     Name: string,
     *     Description?: string|null,
     *     ServerType: 'HOSTED'|'LOCAL',
     *     Url?: string|null,
     *     Command?: string|null,
     *     Args?: list<string>|null,
     *     AuthType: 'OAUTH'|'API_KEY'|'NONE',
     *     OAuthConfig?: AgenticConnectorOAuthConfig|null,
     *     ApiKeySecretArn?: string|null,
     *     AllowedTools?: list<string>|null,
     *     BlockedTools?: list<string>|null,
     *     CreatedAt?: \Aws\Api\DateTimeResult|null,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null,
     *     ActivationStatus: 'ACTIVATED'|'DEACTIVATED'|'PENDING'|'PENDING_DELETE'|'ACTIVATION_ERROR'|'DEACTIVATION_ERROR'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
