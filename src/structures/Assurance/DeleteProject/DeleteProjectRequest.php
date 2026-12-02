<?php

namespace Sunaoka\Aws\Structures\Assurance\DeleteProject;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $environmentArn
 * @property string $project
 */
class DeleteProjectRequest extends Request
{
    /**
     * @param array{
     *     environmentArn: string,
     *     project: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
