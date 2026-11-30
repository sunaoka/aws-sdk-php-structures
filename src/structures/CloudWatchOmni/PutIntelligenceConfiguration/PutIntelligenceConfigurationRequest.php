<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\PutIntelligenceConfiguration;

use Sunaoka\Aws\Structures\Request;

/**
 * @property bool|null $intelligenceEnabled
 * @property string|null $kmsKeyArn
 * @property bool|null $removeKmsKey
 * @property string|null $clientToken
 * @property list<Shapes\IntelligenceNotificationTargetEntry>|null $notificationTargets
 * @property list<Shapes\AutoInvestigationEntry>|null $autoInvestigations
 */
class PutIntelligenceConfigurationRequest extends Request
{
    /**
     * @param array{
     *     intelligenceEnabled?: bool|null,
     *     kmsKeyArn?: string|null,
     *     removeKmsKey?: bool|null,
     *     clientToken?: string|null,
     *     notificationTargets?: list<Shapes\IntelligenceNotificationTargetEntry>|null,
     *     autoInvestigations?: list<Shapes\AutoInvestigationEntry>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
