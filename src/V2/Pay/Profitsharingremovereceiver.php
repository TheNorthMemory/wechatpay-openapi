<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V2\Pay;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 */
interface Profitsharingremovereceiver
{
    /**
     * 删除分账接收方(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v2/pay/profitsharingremovereceiver
     */
    public function post(array $options = [
        'xml' => [
            'mch_id' => '1900000100',
            'brand_mch_id' => '1900000109',
            'sub_mch_id' => '1900000109',
            'appid' => 'wx8888888888888888',
            'sub_appid' => 'wx8888888888888888',
            'sign_type' => 'HMAC-SHA256',
            'receiver' => new \WeChatPay\OpenAPI\JsonStringable([
                'type' => 'MERCHANT_ID | PERSONAL_OPENID | PERSONAL_SUB_OPENID',
                'account' => '190001001',
            ]),
        ],
    ]): ResponseInterface;

    /**
     * 删除分账接收方(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v2/pay/profitsharingremovereceiver
     */
    public function postAsync(array $options = [
        'xml' => [
            'mch_id' => '1900000100',
            'brand_mch_id' => '1900000109',
            'sub_mch_id' => '1900000109',
            'appid' => 'wx8888888888888888',
            'sub_appid' => 'wx8888888888888888',
            'sign_type' => 'HMAC-SHA256',
            'receiver' => new \WeChatPay\OpenAPI\JsonStringable([
                'type' => 'MERCHANT_ID | PERSONAL_OPENID | PERSONAL_SUB_OPENID',
                'account' => '190001001',
            ]),
        ],
    ]): PromiseInterface;
}
