<?php

namespace Sunaoka\Aws\Structures\Context\ExecuteSql;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 * @property string $connectionId
 * @property Shapes\SqlDataQuery $query
 */
class ExecuteSqlRequest extends Request
{
    /**
     * @param array{
     *     agentContextId: string,
     *     connectionId: string,
     *     query: Shapes\SqlDataQuery
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
