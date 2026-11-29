<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class SellerBrandController extends Controller
{
    /** Register a brand (with an optional logo). */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()->brand) {
            return redirect()->route('seller.dashboard');
        }

        $data = $this->validated($request, null);

        $brand = new Brand();
        $brand->forceFill([
            'user_id' => $request->user()->id,
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'district' => $data['district'],
            'address' => $data['address'] ?? null,
            'contact_phone' => $data['contact_phone'] ?? null,
            'website' => $data['website'] ?? null,
        ]);

        if ($request->hasFile('logo')) {
            $brand->logo_path = $request->file('logo')->store('brand-logos', 'public');
        }

        $brand->save();

        return redirect()->route('seller.dashboard');
    }

    /** The brand profile page. */
    public function edit(Request $request): Response
    {
        $brand = $request->user()->brand;

        return Inertia::render('Seller/EditBrand', [
            'brand' => $brand->only(['id', 'name', 'slug', 'description', 'district', 'address', 'contact_phone', 'website', 'logo_path']),
            'districts' => Brand::DISTRICTS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $brand = $request->user()->brand;
        $data = $this->validated($request, $brand->id);

        $brand->forceFill([
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'district' => $data['district'],
            'address' => $data['address'] ?? null,
            'contact_phone' => $data['contact_phone'] ?? null,
            'website' => $data['website'] ?? null,
        ]);

        if ($request->hasFile('logo')) {
            if ($brand->logo_path) {
                Storage::disk('public')->delete($brand->logo_path);
            }
            $brand->logo_path = $request->file('logo')->store('brand-logos', 'public');
        } elseif ($request->boolean('remove_logo') && $brand->logo_path) {
            Storage::disk('public')->delete($brand->logo_path);
            $brand->logo_path = null;
        }

        $brand->save();

        return back();
    }

    private function validated(Request $request, ?int $ignoreId): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('brands', 'name')->ignore($ignoreId)],
            'description' => ['nullable', 'string', 'max:2000'],
            'district' => ['required', Rule::in(Brand::DISTRICTS)],
            'address' => ['nullable', 'string', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30', 'regex:/^\+?[0-9 ()\-]{7,25}$/'],
            'website' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
        ]);
    }
}