<?php
namespace Hubmais\HSmartTef\Services;

class TransactionService extends BaseService
{
    function charge(
        string $terminalId,
        string $amount,
        string $paymentType = 'pix', 
        int $installments = 0, 
        string $paymentTax = 'seller', 
        ?string $brand = null, 
        ?string $rebate = null, 
        ?string $requestId = null,
        ?string $callback = null
    )
    {
        return $this->command(
            'charge',
            $terminalId,
            [
                'amount' => $amount,
                'payment-type' => $paymentType,
                'installments' => $installments,
                'payment-tax' => $paymentTax,
                'rebate' => $rebate,
                'brand' => $brand,
                'request-id' => $requestId,
                'callback' => $callback,
            ]
        );
    }

    function chargeBilletPayment(string $terminalId, string $amount)
    {
        $this->command(
            'charge', 
            $terminalId, 
            [
                'amount' => $amount,
                'payment-type' => 'billet_payment',
            ]
        );
    }
}