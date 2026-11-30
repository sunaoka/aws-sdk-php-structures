<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\UpdateAgenticConnectorActivationStatus\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $ClientId
 * @property string|null $ClientSecretArn
 * @property list<string>|null $Scopes
 * @property string|null $AuthorizationUrl
 * @property string|null $TokenUrl
 */
class AgenticConnectorOAuthConfig extends Shape
{
    /**
     * @param array{
     *     ClientId?: string|null,
     *     ClientSecretArn?: string|null,
     *     Scopes?: list<string>|null,
     *     AuthorizationUrl?: string|null,
     *     TokenUrl?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
