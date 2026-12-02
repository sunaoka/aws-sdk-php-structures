<?php

namespace Sunaoka\Aws\Structures\Continuum\GetCodeIssueArtifact\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $projectPath
 * @property int<1, max>|null $mergeRequestNumber
 * @property string|null $mergeRequestUri
 * @property string|null $headSha
 */
class GitLabTarget extends Shape
{
    /**
     * @param array{
     *     projectPath: string,
     *     mergeRequestNumber?: int<1, max>|null,
     *     mergeRequestUri?: string|null,
     *     headSha?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
