<?php

namespace Sunaoka\Aws\Structures\AppConfigCloudExtension;

class AppConfigCloudExtensionClient extends \Aws\AppConfigCloudExtension\AppConfigCloudExtensionClient
{
    use GetConfiguration\GetConfigurationTrait;
    use GetFlag\GetFlagTrait;
}
