<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\CreateAgenticContext;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $ClientToken
 * @property string $Name
 * @property string|null $Description
 * @property 'STEERING'|'SKILL'|'WORKFLOW' $ContextType
 * @property string $TargetFilePath
 * @property string|null $ContextBody
 * @property list<Shapes\Tag>|null $Tags
 */
class CreateAgenticContextRequest extends Request
{
    /**
     * @param array{
     *     ClientToken?: string|null,
     *     Name: string,
     *     Description?: string|null,
     *     ContextType: 'STEERING'|'SKILL'|'WORKFLOW',
     *     TargetFilePath: string,
     *     ContextBody?: string|null,
     *     Tags?: list<Shapes\Tag>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
