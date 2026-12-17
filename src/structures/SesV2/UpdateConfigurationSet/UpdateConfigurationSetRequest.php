<?php

namespace Sunaoka\Aws\Structures\SesV2\UpdateConfigurationSet;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $ConfigurationSetName
 * @property Shapes\MessageSecurityOptions|null $MessageSecurityOptions
 * @property Shapes\TrackingOptions|null $TrackingOptions
 * @property Shapes\ContactListOptions|null $ContactListOptions
 */
class UpdateConfigurationSetRequest extends Request
{
    /**
     * @param array{
     *     ConfigurationSetName: string,
     *     MessageSecurityOptions?: Shapes\MessageSecurityOptions|null,
     *     TrackingOptions?: Shapes\TrackingOptions|null,
     *     ContactListOptions?: Shapes\ContactListOptions|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
