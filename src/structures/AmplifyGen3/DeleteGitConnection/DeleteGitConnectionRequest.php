<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteGitConnection;

use Sunaoka\Aws\Structures\Request;

/**
 * @property 'GITHUB'|'GITLAB' $Provider
 * @property string $Owner
 */
class DeleteGitConnectionRequest extends Request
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
