<?php

namespace App\Http\Controllers\Api\V1\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CartController extends Controller
{
    public static function middleware(): array
    {
        return [
            'auth:sanctum',
        ];
    }
    public function show()
    {
        // GET /cart
        
        
    }

    public function addItem()
    {
        // POST /cart/items
    }

    public function updateItem($id): RedirectResponse
    {
        // PATCH /cart/items/{id}
    }

    public function removeItem($id)
    {
        // DELETE /cart/items/{id}
    }
}
