<?php

namespace Sunaoka\Aws\Structures\Assurance\UpdateProject;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 * @property list<string>|null $resourceFilters
 */
class UpdateProjectRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string,
     *     resourceFilters?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
