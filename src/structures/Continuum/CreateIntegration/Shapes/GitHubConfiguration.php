<?php

namespace Sunaoka\Aws\Structures\Continuum\CreateIntegration\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property GitHubAuthorizationConfiguration|null $authorization
 * @property string|null $organizationName
 * @property string|null $accessToken
 */
class GitHubConfiguration extends Shape
{
    /**
     * @param array{
     *     authorization?: GitHubAuthorizationConfiguration|null,
     *     organizationName?: string|null,
     *     accessToken?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
