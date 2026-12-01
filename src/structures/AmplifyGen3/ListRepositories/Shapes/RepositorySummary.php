<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListRepositories\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'GITHUB'|'GITLAB' $Provider
 * @property string $Owner
 * @property string $Name
 * @property string $DefaultBranch
 * @property string $RepositoryPath
 * @property \Aws\Api\DateTimeResult|null $UpdatedAt
 * @property string|null $CloneUrl
 */
class RepositorySummary extends Shape
{
    /**
     * @param array{
     *     Provider: 'GITHUB'|'GITLAB',
     *     Owner: string,
     *     Name: string,
     *     DefaultBranch: string,
     *     RepositoryPath: string,
     *     UpdatedAt?: \Aws\Api\DateTimeResult|null,
     *     CloneUrl?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
