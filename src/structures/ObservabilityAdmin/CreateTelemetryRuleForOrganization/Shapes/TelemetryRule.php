<?php

namespace Sunaoka\Aws\Structures\ObservabilityAdmin\CreateTelemetryRuleForOrganization\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'AWS::EC2::Instance'|'AWS::EC2::VPC'|'AWS::Lambda::Function'|'AWS::CloudTrail'|'AWS::EKS::Cluster'|'AWS::WAFv2::WebACL'|'AWS::ElasticLoadBalancingV2::LoadBalancer'|'AWS::Route53Resolver::ResolverEndpoint'|'AWS::BedrockAgentCore::Runtime'|'AWS::BedrockAgentCore::Browser'|'AWS::BedrockAgentCore::CodeInterpreter'|'AWS::BedrockAgentCore::Gateway'|'AWS::BedrockAgentCore::Memory'|'AWS::BedrockAgentCore::WorkloadIdentity'|'AWS::BedrockAgentCore::PaymentManager'|'AWS::SecurityHub::Hub'|'AWS::CloudFront::Distribution'|'AWS::SecurityHub::HubV2'|'AWS::CloudWatch::OTelEnrichment'|'AWS::MSK::Cluster'|'AWS::S3::Bucket'|'AWS::Bedrock::KnowledgeBase'|'AWS::XRay::TransactionSearchConfig'|'AWS::CloudWatchOmni'|'AWS::NetworkFirewall::Firewall'|'AWS::Config::ConfigurationRecorder'|null $ResourceType
 * @property 'Logs'|'Metrics'|'Traces'|'Insights' $TelemetryType
 * @property list<'VPC_FLOW_LOGS'|'ROUTE53_RESOLVER_QUERY_LOGS'|'EKS_AUDIT_LOGS'|'EKS_AUTHENTICATOR_LOGS'|'EKS_CONTROLLER_MANAGER_LOGS'|'EKS_SCHEDULER_LOGS'|'EKS_API_LOGS'>|null $TelemetrySourceTypes
 * @property TelemetryDestinationConfiguration|null $DestinationConfiguration
 * @property string|null $Scope
 * @property string|null $SelectionCriteria
 * @property bool|null $AllowFieldUpdates
 * @property list<string>|null $Regions
 * @property bool|null $AllRegions
 */
class TelemetryRule extends Shape
{
    /**
     * @param array{
     *     ResourceType?: 'AWS::EC2::Instance'|'AWS::EC2::VPC'|'AWS::Lambda::Function'|'AWS::CloudTrail'|'AWS::EKS::Cluster'|'AWS::WAFv2::WebACL'|'AWS::ElasticLoadBalancingV2::LoadBalancer'|'AWS::Route53Resolver::ResolverEndpoint'|'AWS::BedrockAgentCore::Runtime'|'AWS::BedrockAgentCore::Browser'|'AWS::BedrockAgentCore::CodeInterpreter'|'AWS::BedrockAgentCore::Gateway'|'AWS::BedrockAgentCore::Memory'|'AWS::BedrockAgentCore::WorkloadIdentity'|'AWS::BedrockAgentCore::PaymentManager'|'AWS::SecurityHub::Hub'|'AWS::CloudFront::Distribution'|'AWS::SecurityHub::HubV2'|'AWS::CloudWatch::OTelEnrichment'|'AWS::MSK::Cluster'|'AWS::S3::Bucket'|'AWS::Bedrock::KnowledgeBase'|'AWS::XRay::TransactionSearchConfig'|'AWS::CloudWatchOmni'|'AWS::NetworkFirewall::Firewall'|'AWS::Config::ConfigurationRecorder'|null,
     *     TelemetryType: 'Logs'|'Metrics'|'Traces'|'Insights',
     *     TelemetrySourceTypes?: list<'VPC_FLOW_LOGS'|'ROUTE53_RESOLVER_QUERY_LOGS'|'EKS_AUDIT_LOGS'|'EKS_AUTHENTICATOR_LOGS'|'EKS_CONTROLLER_MANAGER_LOGS'|'EKS_SCHEDULER_LOGS'|'EKS_API_LOGS'>|null,
     *     DestinationConfiguration?: TelemetryDestinationConfiguration|null,
     *     Scope?: string|null,
     *     SelectionCriteria?: string|null,
     *     AllowFieldUpdates?: bool|null,
     *     Regions?: list<string>|null,
     *     AllRegions?: bool|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
