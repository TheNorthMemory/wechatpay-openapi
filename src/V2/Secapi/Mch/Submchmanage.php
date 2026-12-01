<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V2\Secapi\Mch;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 */
interface Submchmanage
{
    /**
     * 银行特约商户录入/银行特约商户资料查询(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v2/secapi/mch/submchmanage
     */
    public function post(array $options = [
        'security' => true,
        'xml' => [
            'appid' => 'wxd678efh567hg6787',
            'mch_id' => '1230000109',
            'merchant_name' => '商户名称',
            'sub_mch_id' => '1230000109',
            'page_index' => '1',
            'page_size' => '10',
            'merchant_shortname' => '商户简称',
            'service_phone' => '075586010000',
            'contact' => '联系人',
            'contact_phone' => '13000000000',
            'contact_email' => 'test@test.com',
            'channel_id' => '10100000',
            'business' => '101',
            'contact_wechatid_type' => 'type_openid',
            'contact_wechatid' => 'OPENID_012312321',
            'merchant_remark' => '商户的唯一备注',
        ],
        'nonceless' => true,
        'query' => [
            'action' => 'add | query',
        ],
    ]): ResponseInterface;

    /**
     * 银行特约商户录入/银行特约商户资料查询(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v2/secapi/mch/submchmanage
     */
    public function postAsync(array $options = [
        'security' => true,
        'xml' => [
            'appid' => 'wxd678efh567hg6787',
            'mch_id' => '1230000109',
            'merchant_name' => '商户名称',
            'sub_mch_id' => '1230000109',
            'page_index' => '1',
            'page_size' => '10',
            'merchant_shortname' => '商户简称',
            'service_phone' => '075586010000',
            'contact' => '联系人',
            'contact_phone' => '13000000000',
            'contact_email' => 'test@test.com',
            'channel_id' => '10100000',
            'business' => '101',
            'contact_wechatid_type' => 'type_openid',
            'contact_wechatid' => 'OPENID_012312321',
            'merchant_remark' => '商户的唯一备注',
        ],
        'nonceless' => true,
        'query' => [
            'action' => 'add | query',
        ],
    ]): PromiseInterface;
}
