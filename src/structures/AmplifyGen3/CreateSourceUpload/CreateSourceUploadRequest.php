<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateSourceUpload;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\ZipUploadRequest $ZipUpload
 */
class CreateSourceUploadRequest extends Request
{
    /**
     * @param array{ZipUpload: Shapes\ZipUploadRequest} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
