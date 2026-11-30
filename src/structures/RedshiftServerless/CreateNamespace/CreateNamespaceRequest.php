<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateNamespace;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $namespaceName
 * @property string|null $adminUsername
 * @property string|null $adminUserPassword
 * @property string|null $dbName
 * @property string|null $kmsKeyId
 * @property string|null $defaultIamRoleArn
 * @property list<string>|null $iamRoles
 * @property list<'useractivitylog'|'userlog'|'connectionlog'>|null $logExports
 * @property list<Shapes\Tag>|null $tags
 * @property bool|null $manageAdminPassword
 * @property string|null $adminPasswordSecretKmsKeyId
 * @property string|null $redshiftIdcApplicationArn
 * @property Shapes\IdentityConfiguration|null $identityConfiguration
 */
class CreateNamespaceRequest extends Request
{
    /**
     * @param array{
     *     namespaceName: string,
     *     adminUsername?: string|null,
     *     adminUserPassword?: string|null,
     *     dbName?: string|null,
     *     kmsKeyId?: string|null,
     *     defaultIamRoleArn?: string|null,
     *     iamRoles?: list<string>|null,
     *     logExports?: list<'useractivitylog'|'userlog'|'connectionlog'>|null,
     *     tags?: list<Shapes\Tag>|null,
     *     manageAdminPassword?: bool|null,
     *     adminPasswordSecretKmsKeyId?: string|null,
     *     redshiftIdcApplicationArn?: string|null,
     *     identityConfiguration?: Shapes\IdentityConfiguration|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
