<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SellerCardController extends Controller
{
    public function show(Request $request): Response
    {
        $user = $request->user();
        $brand = $user->brand;

        return Inertia::render('Seller/WelcomeCard', [
            'brand' => $brand->only(['name', 'tagline', 'district', 'country', 'logo_path', 'category']),
            'seller' => $user->name,
            'sellerId' => 'CT-'.str_pad((string) $brand->id, 5, '0', STR_PAD_LEFT),
            'approvedAt' => ($brand->reviewed_at ?? $brand->created_at)?->format('d F Y'),
        ]);
    }
}