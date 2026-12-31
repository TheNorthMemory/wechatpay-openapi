<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V3\Mobileplus\Contract;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 */
interface Terminatecontract
{
    /**
     * 解约(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/mobileplus/contract/terminatecontract
     */
    public function post(array $options = [
        'json' => [
            'openid' => 'oUpF8uMuAJOM2pxb1Q',
            'sub_mchid' => '1900000109',
            'sub_openid' => 'oUpF8uMuAJOM2pxb1Q',
            'contract_no' => '2045011120563805041758214605',
            'terminate_scene' => 'UNKNOWN | MERCHANT_TERMINATE',
        ],
    ]): ResponseInterface;

    /**
     * 解约(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/mobileplus/contract/terminatecontract
     */
    public function postAsync(array $options = [
        'json' => [
            'openid' => 'oUpF8uMuAJOM2pxb1Q',
            'sub_mchid' => '1900000109',
            'sub_openid' => 'oUpF8uMuAJOM2pxb1Q',
            'contract_no' => '2045011120563805041758214605',
            'terminate_scene' => 'UNKNOWN | MERCHANT_TERMINATE',
        ],
    ]): PromiseInterface;
}
