<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V3\Payscore\Acquiringbank\Serviceorder;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 */
interface Deduction
{
    /**
     * 从业机构查询微信支付分扣款信息(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/payscore/acquiringbank/serviceorder/deduction
     */
    public function get(array $options = [
        'query' => [
            'service_id' => '2002000000000558128851361561536',
            'appid' => 'wxd678efh567hg6787',
            'sub_mchid' => '1900000109',
            'sub_appid' => 'wxd678efh567hg6999',
            'channel_id' => '1230000109',
            'out_order_no' => '1234323JKHDFE1243252',
        ],
    ]): ResponseInterface;

    /**
     * 从业机构查询微信支付分扣款信息(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/payscore/acquiringbank/serviceorder/deduction
     */
    public function getAsync(array $options = [
        'query' => [
            'service_id' => '2002000000000558128851361561536',
            'appid' => 'wxd678efh567hg6787',
            'sub_mchid' => '1900000109',
            'sub_appid' => 'wxd678efh567hg6999',
            'channel_id' => '1230000109',
            'out_order_no' => '1234323JKHDFE1243252',
        ],
    ]): PromiseInterface;
}
