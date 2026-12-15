<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\GetTestTemplate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $testTemplateArn
 * @property string|null $testTemplateVersion
 */
class GetTestTemplateRequest extends Request
{
    /**
     * @param array{
     *     testTemplateArn: string,
     *     testTemplateVersion?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
