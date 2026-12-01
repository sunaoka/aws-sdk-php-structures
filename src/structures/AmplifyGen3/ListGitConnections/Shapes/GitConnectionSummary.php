<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListGitConnections\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'GITHUB'|'GITLAB' $Provider
 * @property string $Owner
 */
class GitConnectionSummary extends Shape
{
    /**
     * @param array{
     *     Provider: 'GITHUB'|'GITLAB',
     *     Owner: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
