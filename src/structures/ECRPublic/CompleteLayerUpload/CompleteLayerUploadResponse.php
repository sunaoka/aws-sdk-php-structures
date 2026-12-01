<?php

namespace Sunaoka\Aws\Structures\ECRPublic\CompleteLayerUpload;

use Sunaoka\Aws\Structures\Response;

/**
 * @property string|null $registryId
 * @property string|null $repositoryName
 * @property 'FREE'|'PREMIUM'|null $repositoryType
 * @property string|null $uploadId
 * @property string|null $layerDigest
 */
class CompleteLayerUploadResponse extends Response
{
}
