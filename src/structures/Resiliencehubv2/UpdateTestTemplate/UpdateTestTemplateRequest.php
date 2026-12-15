<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\UpdateTestTemplate;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $testTemplateArn
 * @property string|null $description
 * @property bool|null $sharingEnabled
 */
class UpdateTestTemplateRequest extends Request
{
    /**
     * @param array{
     *     testTemplateArn: string,
     *     description?: string|null,
     *     sharingEnabled?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
