<?php


namespace Lifecell\DXWrapper\Api;


interface AgentLoginRepositoryInterface
{
    /**
     * @return \Lifecell\DXWrapper\Api\Data\AgentLoginInterface[]
     */
    public function loginByPhone($phone, $password);
}
