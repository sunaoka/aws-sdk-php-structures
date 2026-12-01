<?php

namespace Sunaoka\Aws\Structures\LakeFormation\AnalyzeAccess;

use Sunaoka\Aws\Structures\Request;

/**
 * @property Shapes\DataLakePrincipal $Principal
 * @property list<string>|null $Groups
 * @property list<Shapes\ContextAttribute>|null $ContextAttributes
 * @property Shapes\ResourceShape $Resource
 */
class AnalyzeAccessRequest extends Request
{
    /**
     * @param array{
     *     Principal: Shapes\DataLakePrincipal,
     *     Groups?: list<string>|null,
     *     ContextAttributes?: list<Shapes\ContextAttribute>|null,
     *     Resource: Shapes\ResourceShape
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
