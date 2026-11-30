<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetAgentDownload;

trait GetAgentDownloadTrait
{
    /**
     * @param GetAgentDownloadRequest $args
     * @return GetAgentDownloadResponse
     */
    public function getAgentDownload(GetAgentDownloadRequest $args)
    {
        $result = parent::getAgentDownload($args->toArray());
        return new GetAgentDownloadResponse($result->toArray());
    }
}
