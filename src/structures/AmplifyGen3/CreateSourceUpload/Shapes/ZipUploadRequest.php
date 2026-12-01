<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\CreateSourceUpload\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Digest
 */
class ZipUploadRequest extends Shape
{
    /**
     * @param array{Digest: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
