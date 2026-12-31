<?php declare(strict_types=1);/* Generated file. DO NOT EDIT! */

namespace WeChatPay\OpenAPI\V3\Mobileplus\Contract;

use Psr\Http\Message\ResponseInterface;
use GuzzleHttp\Promise\PromiseInterface;

/**
 */
interface Querycontractbyoutcontractno
{
    /**
     * 通过商户签约号查询签约信息(同步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/mobileplus/contract/querycontractbyoutcontractno
     */
    public function get(array $options = [
        'query' => [
            'openid' => 'oUpF8uMuAJOM2pxb1Q',
            'plan_id' => '101164396123311331',
            'out_contract_no' => '20190806125346',
        ],
    ]): ResponseInterface;

    /**
     * 通过商户签约号查询签约信息(异步模式)
     * @param array<string,mixed> $options
     * @link https://wechatpay.im/openapi/v3/mobileplus/contract/querycontractbyoutcontractno
     */
    public function getAsync(array $options = [
        'query' => [
            'openid' => 'oUpF8uMuAJOM2pxb1Q',
            'plan_id' => '101164396123311331',
            'out_contract_no' => '20190806125346',
        ],
    ]): PromiseInterface;
}
