<?php

namespace Sunaoka\Aws\Structures\LakeFormation\AnalyzeAccess\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DataLakePrincipal|null $Principal
 * @property ResourceShape|null $Resource
 * @property list<'ALL'|'SELECT'|'ALTER'|'DROP'|'DELETE'|'INSERT'|'DESCRIBE'|'CREATE_DATABASE'|'CREATE_TABLE'|'DATA_LOCATION_ACCESS'|'CREATE_LF_TAG'|'ASSOCIATE'|'GRANT_WITH_LF_TAG_EXPRESSION'|'CREATE_LF_TAG_EXPRESSION'|'CREATE_CATALOG'|'SUPER_USER'|'EXECUTE'>|null $Actions
 * @property string|null $IssuingSource
 * @property Condition|null $Condition
 */
class AccessContribution extends Shape
{
    /**
     * @param array{
     *     Principal?: DataLakePrincipal|null,
     *     Resource?: ResourceShape|null,
     *     Actions?: list<'ALL'|'SELECT'|'ALTER'|'DROP'|'DELETE'|'INSERT'|'DESCRIBE'|'CREATE_DATABASE'|'CREATE_TABLE'|'DATA_LOCATION_ACCESS'|'CREATE_LF_TAG'|'ASSOCIATE'|'GRANT_WITH_LF_TAG_EXPRESSION'|'CREATE_LF_TAG_EXPRESSION'|'CREATE_CATALOG'|'SUPER_USER'|'EXECUTE'>|null,
     *     IssuingSource?: string|null,
     *     Condition?: Condition|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
