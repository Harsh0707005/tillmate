<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\DigitalItemsController as WebDigitalItemsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DigitalItemsController extends Controller
{
    protected $webController;

    public function __construct()
    {
        $this->webController = app(WebDigitalItemsController::class);
    }

    /**
     * Get gift cards for POS
     */
    public function getGiftCards(Request $request)
    {
        Log::info('[API] Digital Items: getGiftCards called', [
            'page' => $request->input('page'),
            'search' => $request->input('search'),
            'countryCode' => $request->input('countryCode'),
        ]);

        // Delegate to web controller
        return $this->webController->getGiftCards($request);
    }

    /**
     * Get mobile topup products for POS
     */
    public function getTopupProducts(Request $request)
    {
        Log::info('[API] Digital Items: getTopupProducts called', [
            'search' => $request->input('search'),
            'countryCode' => $request->input('countryCode'),
        ]);

        // Delegate to web controller
        return $this->webController->getTopupProducts($request);
    }

    /**
     * Get countries list for filtering
     */
    public function getCountries(Request $request)
    {
        Log::info('[API] Digital Items: getCountries called');

        // Delegate to web controller
        return $this->webController->getCountries($request);
    }

    /**
     * Purchase gift card
     */
    public function purchaseGiftCard(Request $request)
    {
        Log::info('[API] Digital Items: purchaseGiftCard called', [
            'product_id' => $request->input('product_id'),
            'amount' => $request->input('amount'),
        ]);

        // Delegate to web controller
        return $this->webController->purchaseGiftCard($request);
    }

    /**
     * Purchase mobile topup
     */
    public function purchaseTopup(Request $request)
    {
        Log::info('[API] Digital Items: purchaseTopup called', [
            'product_id' => $request->input('product_id'),
            'phone_number' => $request->input('phone_number'),
        ]);

        // Delegate to web controller
        return $this->webController->purchaseTopup($request);
    }
}
