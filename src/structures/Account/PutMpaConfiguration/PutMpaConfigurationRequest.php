<?php

namespace Sunaoka\Aws\Structures\Account\PutMpaConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $MpaApprovalTeamArn
 * @property 'V1' $ProtectedActionsVersion
 * @property string|null $ClientToken
 * @property string|null $RequesterComment
 */
class PutMpaConfigurationRequest extends Request
{
    /**
     * @param array{
     *     MpaApprovalTeamArn: string,
     *     ProtectedActionsVersion: 'V1',
     *     ClientToken?: string|null,
     *     RequesterComment?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
