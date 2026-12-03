<?php

namespace Sunaoka\Aws\Structures\DevOpsAgent\UpdateAssociation\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SourceAwsConfiguration|null $sourceAws
 * @property SourceAwsOrgConfiguration|null $sourceAwsOrg
 * @property AWSConfiguration|null $aws
 * @property GitHubConfiguration|null $github
 * @property SlackConfiguration|null $slack
 * @property DynatraceConfiguration|null $dynatrace
 * @property ServiceNowConfiguration|null $servicenow
 * @property MCPServerNewRelicConfiguration|null $mcpservernewrelic
 * @property MCPServerDatadogConfiguration|null $mcpserverdatadog
 * @property MCPServerConfiguration|null $mcpserver
 * @property GitLabConfiguration|null $gitlab
 * @property MCPServerSplunkConfiguration|null $mcpserversplunk
 * @property EventChannelConfiguration|null $eventChannel
 * @property AzureConfiguration|null $azure
 * @property AzureDevOpsConfiguration|null $azuredevops
 * @property MCPServerGrafanaConfiguration|null $mcpservergrafana
 * @property PagerDutyConfiguration|null $pagerduty
 * @property MCPServerSigV4Configuration|null $mcpserversigv4
 * @property RemoteAgentConfiguration|null $remoteagent
 * @property RemoteAgentSigV4Configuration|null $remoteagentsigv4
 * @property MSTeamsConfiguration|null $msteams
 * @property AgentSpaceConfiguration|null $agentspace
 * @property ReleaseManagementConfiguration|null $releaseManagement
 */
class ServiceConfiguration extends Shape
{
    /**
     * @param array{
     *     sourceAws?: SourceAwsConfiguration|null,
     *     sourceAwsOrg?: SourceAwsOrgConfiguration|null,
     *     aws?: AWSConfiguration|null,
     *     github?: GitHubConfiguration|null,
     *     slack?: SlackConfiguration|null,
     *     dynatrace?: DynatraceConfiguration|null,
     *     servicenow?: ServiceNowConfiguration|null,
     *     mcpservernewrelic?: MCPServerNewRelicConfiguration|null,
     *     mcpserverdatadog?: MCPServerDatadogConfiguration|null,
     *     mcpserver?: MCPServerConfiguration|null,
     *     gitlab?: GitLabConfiguration|null,
     *     mcpserversplunk?: MCPServerSplunkConfiguration|null,
     *     eventChannel?: EventChannelConfiguration|null,
     *     azure?: AzureConfiguration|null,
     *     azuredevops?: AzureDevOpsConfiguration|null,
     *     mcpservergrafana?: MCPServerGrafanaConfiguration|null,
     *     pagerduty?: PagerDutyConfiguration|null,
     *     mcpserversigv4?: MCPServerSigV4Configuration|null,
     *     remoteagent?: RemoteAgentConfiguration|null,
     *     remoteagentsigv4?: RemoteAgentSigV4Configuration|null,
     *     msteams?: MSTeamsConfiguration|null,
     *     agentspace?: AgentSpaceConfiguration|null,
     *     releaseManagement?: ReleaseManagementConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
