<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetSourceUpload;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $SourceUploadId
 */
class GetSourceUploadRequest extends Request
{
    /**
     * @param array{SourceUploadId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
