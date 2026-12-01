<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\StartCacheRevalidation;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property string $DeploymentId
 * @property list<string> $CacheTags
 * @property int<0, 31536000>|null $ExpirationPeriodSeconds
 */
class StartCacheRevalidationRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     DeploymentId: string,
     *     CacheTags: list<string>,
     *     ExpirationPeriodSeconds?: int<0, 31536000>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
