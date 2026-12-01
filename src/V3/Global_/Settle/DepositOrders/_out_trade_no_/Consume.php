<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V3\Global_\Settle\DepositOrders\_out_trade_no_;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 */
interface Consume
{
    /**
     * 押金消费(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/global/settle/deposit-orders/%7Bout_trade_no%7D/consume
     */
    public function post(array $options = [
        'base_uri' => 'https://apihk.mch.weixin.qq.com/', // 跨境(香港接入)
        'out_trade_no' => '1217752501201407033233368018',
        'json' => [
            'consume_amount' => '9990',
            'consume_amount_currency' => 'HKD',
            'sp_appid' => 'wx8888888888888888',
            'sub_appid' => 'wx8888888888888888',
            'sub_mchid' => '1900000109',
        ],
    ]): ResponseInterface;

    /**
     * 押金消费(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/global/settle/deposit-orders/%7Bout_trade_no%7D/consume
     */
    public function postAsync(array $options = [
        'base_uri' => 'https://apihk.mch.weixin.qq.com/', // 跨境(香港接入)
        'out_trade_no' => '1217752501201407033233368018',
        'json' => [
            'consume_amount' => '9990',
            'consume_amount_currency' => 'HKD',
            'sp_appid' => 'wx8888888888888888',
            'sub_appid' => 'wx8888888888888888',
            'sub_mchid' => '1900000109',
        ],
    ]): PromiseInterface;
}
