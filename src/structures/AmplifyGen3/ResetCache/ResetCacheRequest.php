<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ResetCache;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $AppName
 * @property string $EnvironmentName
 * @property string $DeploymentId
 * @property list<string> $CacheTags
 */
class ResetCacheRequest extends Request
{
    /**
     * @param array{
     *     AppName: string,
     *     EnvironmentName: string,
     *     DeploymentId: string,
     *     CacheTags: list<string>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
