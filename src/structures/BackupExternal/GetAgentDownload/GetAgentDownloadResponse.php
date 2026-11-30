<?php

namespace Sunaoka\Aws\Structures\BackupExternal\GetAgentDownload;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string $AgentDownloadUrl
 * @property string $AgentVersion
 * @property string|null $SigningCertificateDownloadUrl
 * @property string|null $AgentCertificateBundleDownloadUrl
 */
class GetAgentDownloadResponse extends Response
{
}
