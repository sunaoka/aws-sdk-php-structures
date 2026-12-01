<?php

namespace Sunaoka\Aws\Structures\LakeFormation\AnalyzeAccess\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DataLakePrincipal|null $Principal
 * @property list<'ALL'|'SELECT'|'ALTER'|'DROP'|'DELETE'|'INSERT'|'DESCRIBE'|'CREATE_DATABASE'|'CREATE_TABLE'|'DATA_LOCATION_ACCESS'|'CREATE_LF_TAG'|'ASSOCIATE'|'GRANT_WITH_LF_TAG_EXPRESSION'|'CREATE_LF_TAG_EXPRESSION'|'CREATE_CATALOG'|'SUPER_USER'|'EXECUTE'>|null $AuthorizedActions
 * @property SelectActionDetails|null $SelectActionDetails
 * @property list<AccessContribution>|null $ContributingGrants
 * @property list<RLSContribution>|null $ContributingRLSPolicies
 */
class AccessDecision extends Shape
{
    /**
     * @param array{
     *     Principal?: DataLakePrincipal|null,
     *     AuthorizedActions?: list<'ALL'|'SELECT'|'ALTER'|'DROP'|'DELETE'|'INSERT'|'DESCRIBE'|'CREATE_DATABASE'|'CREATE_TABLE'|'DATA_LOCATION_ACCESS'|'CREATE_LF_TAG'|'ASSOCIATE'|'GRANT_WITH_LF_TAG_EXPRESSION'|'CREATE_LF_TAG_EXPRESSION'|'CREATE_CATALOG'|'SUPER_USER'|'EXECUTE'>|null,
     *     SelectActionDetails?: SelectActionDetails|null,
     *     ContributingGrants?: list<AccessContribution>|null,
     *     ContributingRLSPolicies?: list<RLSContribution>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
