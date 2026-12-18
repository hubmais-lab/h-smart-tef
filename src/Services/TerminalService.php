<?php
namespace Hubmais\HSmartTef\Services;

use Hubmais\HClient\Support\EndpointBuilder;

class TerminalService extends BaseService
{
    protected function getBasePathSeller(string $sellerId): string
    {
        return EndpointBuilder::marketplaceSellerPath($this->client, 'terminals', $sellerId);
    }
    
    function list(
        int $page = 1,
        int $limit = 12,
        ?string $sellerId = null,
        ?string $search = null,
        ?bool $smart = null
    )
    {
        if(!$sellerId && function_exists('config'))
            $sellerId = config('h-client.seller_id');

        if(!$sellerId)
            throw new \Exception('SellerId not found.', 400);

        return $this->client->get($this->getBasePathSeller($sellerId), array_filter(compact('page','limit', 'search', 'smart')));
    }
}