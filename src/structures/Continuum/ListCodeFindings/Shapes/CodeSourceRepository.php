<?php

namespace Sunaoka\Aws\Structures\Continuum\ListCodeFindings\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $integrationId
 * @property 'GITHUB'|'GITLAB'|'S3' $provider
 * @property string $repository
 * @property string $workspaceName
 * @property string|null $commitSha
 * @property string|null $branch
 */
class CodeSourceRepository extends Shape
{
    /**
     * @param array{
     *     integrationId: string,
     *     provider: 'GITHUB'|'GITLAB'|'S3',
     *     repository: string,
     *     workspaceName: string,
     *     commitSha?: string|null,
     *     branch?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
