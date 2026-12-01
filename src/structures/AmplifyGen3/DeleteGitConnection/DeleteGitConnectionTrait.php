<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\DeleteGitConnection;

trait DeleteGitConnectionTrait
{
    /**
     * @param DeleteGitConnectionRequest $args
     * @return void
     */
    public function deleteGitConnection(DeleteGitConnectionRequest $args)
    {
        parent::deleteGitConnection($args->toArray());
    }
}
