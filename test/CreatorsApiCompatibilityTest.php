<?php

namespace Amazon\CreatorsAPI\v1\Test;

use Amazon\CreatorsAPI\v1\Configuration;
use Amazon\CreatorsAPI\v1\com\amazon\creators\api\DefaultApi;
use Amazon\CreatorsAPI\v1\com\amazon\creators\auth\OAuth2TokenManager;
use Amazon\CreatorsAPI\v1\com\amazon\creators\model\FeedType;
use Amazon\CreatorsAPI\v1\com\amazon\creators\model\GetFeedRequestContent;
use Amazon\CreatorsAPI\v1\com\amazon\creators\model\GetItemsRequestContent;
use Amazon\CreatorsAPI\v1\com\amazon\creators\model\GetReportRequestContent;
use Amazon\CreatorsAPI\v1\com\amazon\creators\model\ReportType;
use Amazon\CreatorsAPI\v1\com\amazon\creators\model\SearchItemsRequestContent;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use PHPUnit\Framework\TestCase;

class CreatorsApiCompatibilityTest extends TestCase
{
    /** @dataProvider credentialVersions */
    public function test_catalog_requests_keep_the_correct_authentication_header(string $version, string $authorization): void
    {
        $config = (new Configuration())
            ->setCredentialId('test-credential-id')
            ->setCredentialSecret('test-credential-secret')
            ->setVersion($version);
        $api = new DefaultApi(new Client(['handler' => HandlerStack::create(new MockHandler())]), $config);
        $tokenManager = $this->createMock(OAuth2TokenManager::class);
        $tokenManager->method('getToken')->willReturn('test-access-token');
        foreach ([
            'tokenManager' => $tokenManager,
            'cachedCredentialId' => $config->getCredentialId(),
            'cachedCredentialSecret' => $config->getCredentialSecret(),
            'cachedVersion' => $version,
            'cachedAuthEndpoint' => $config->getAuthEndpoint(),
        ] as $name => $value) {
            (new \ReflectionProperty(DefaultApi::class, $name))->setValue($api, $value);
        }
        $content = new GetItemsRequestContent([
            'itemIds' => ['B000000001'], 'partnerTag' => 'example-21', 'marketplace' => 'www.amazon.in',
        ]);
        $request = $api->getItemsRequest('www.amazon.in', $content);

        self::assertSame($authorization, $request->getHeaderLine('Authorization'));
        self::assertSame('www.amazon.in', $request->getHeaderLine('x-marketplace'));
        self::assertSame('creatorsapi-php-sdk/1.3.0', $request->getHeaderLine('User-Agent'));
    }

    public static function credentialVersions(): array
    {
        return [
            ['3.1', 'Bearer test-access-token'],
            ['3.2', 'Bearer test-access-token'],
            ['3.3', 'Bearer test-access-token'],
            ['2.1', 'Bearer test-access-token, Version 2.1'],
            ['2.2', 'Bearer test-access-token, Version 2.2'],
            ['2.3', 'Bearer test-access-token, Version 2.3'],
        ];
    }

    public function test_search_requires_a_partner_tag_and_accepts_a_valid_tag(): void
    {
        $request = new SearchItemsRequestContent();
        self::assertContains("'partnerTag' can't be null", $request->listInvalidProperties());
        $request->setPartnerTag('example-21');
        self::assertNotContains("'partnerTag' can't be null", $request->listInvalidProperties());
        self::assertSame('example-21', json_decode(json_encode($request), true)['partnerTag']);
    }

    public function test_search_rejects_a_missing_request_body_before_authentication(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('searchItemsRequestContent');
        (new DefaultApi())->searchItemsRequest('www.amazon.in', null);
    }

    public function test_feed_and_report_routing_fields_are_serialized(): void
    {
        $feed = new GetFeedRequestContent(['feedId' => 'test-feed', 'feedType' => FeedType::PRODUCT_FEEDS]);
        $report = new GetReportRequestContent(['reportId' => 'test-report', 'reportType' => ReportType::CONNECTIONS]);
        self::assertSame('PRODUCT_FEEDS', json_decode(json_encode($feed), true)['feedType']);
        self::assertSame('CREATOR_CONNECTIONS', json_decode(json_encode($report), true)['reportType']);
    }

    public function test_debug_output_reports_the_current_sdk_version(): void
    {
        self::assertStringContainsString('SDK Package Version: 1.3.0', Configuration::toDebugReport());
    }
}
