<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\GetDbCredentials;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string|null $dbName
 * @property int|null $durationSeconds
 * @property string|null $workgroupName
 * @property string|null $customDomainName
 */
class GetDbCredentialsRequest extends Request
{
    /**
     * @param array{
     *     dbName?: string|null,
     *     durationSeconds?: int|null,
     *     workgroupName?: string|null,
     *     customDomainName?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
