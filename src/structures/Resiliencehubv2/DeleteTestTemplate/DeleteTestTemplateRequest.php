<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\DeleteTestTemplate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $testTemplateArn
 */
class DeleteTestTemplateRequest extends Request
{
    /**
     * @param array{testTemplateArn: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
