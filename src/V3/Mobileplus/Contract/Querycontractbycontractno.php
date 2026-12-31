<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V3\Mobileplus\Contract;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 */
interface Querycontractbycontractno
{
    /**
     * 通过签约协议号查询签约信息(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/mobileplus/contract/querycontractbycontractno
     */
    public function get(array $options = [
        'query' => [
            'openid' => 'oUpF8uMuAJOM2pxb1Q',
            'contract_no' => '2045011120563805041758214605',
        ],
    ]): ResponseInterface;

    /**
     * 通过签约协议号查询签约信息(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/mobileplus/contract/querycontractbycontractno
     */
    public function getAsync(array $options = [
        'query' => [
            'openid' => 'oUpF8uMuAJOM2pxb1Q',
            'contract_no' => '2045011120563805041758214605',
        ],
    ]): PromiseInterface;
}
