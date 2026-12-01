<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\BrandApprovedMail;
use App\Mail\BrandDeclinedMail;
use App\Mail\BrandMessageMail;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;
use Inertia\Response;

class BrandApprovalController extends Controller
{
    private const STATUSES = ['pending', 'approved', 'declined'];

    public function index(Request $request): Response
    {
        $status = in_array($request->query('status'), self::STATUSES, true) ? $request->query('status') : 'pending';

        $counts = Brand::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $brands = Brand::with('user:id,name,email')
            ->where('status', $status)
            ->orderByDesc('id')
            ->get(['id', 'user_id', 'name', 'district', 'country', 'logo_path', 'category', 'status', 'created_at']);

        return Inertia::render('Admin/Brands/Index', [
            'brands' => $brands,
            'status' => $status,
            'counts' => [
                'pending' => (int) ($counts['pending'] ?? 0),
                'approved' => (int) ($counts['approved'] ?? 0),
                'declined' => (int) ($counts['declined'] ?? 0),
            ],
        ]);
    }

    public function show(Brand $brand): Response
    {
        $brand->load(['user:id,name,email,phone,created_at', 'messages'])->loadCount('products');

        return Inertia::render('Admin/Brands/Show', ['brand' => $brand]);
    }

    public function approve(Brand $brand): RedirectResponse
    {
        $brand->forceFill(['status' => 'approved', 'decline_reason' => null, 'reviewed_at' => now()])->save();

        $this->send($brand, new BrandApprovedMail($brand));

        return back();
    }

    public function decline(Request $request, Brand $brand): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'min:5', 'max:500']]);

        $brand->forceFill(['status' => 'declined', 'decline_reason' => $data['reason'], 'reviewed_at' => now()])->save();

        $this->send($brand, new BrandDeclinedMail($brand));

        return back();
    }

    public function message(Request $request, Brand $brand): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'min:2', 'max:1000']]);

        $brand->messages()->create([
            'user_id' => $request->user()->id,
            'from_admin' => true,
            'body' => $data['body'],
        ]);

        $this->send($brand, new BrandMessageMail($brand, $data['body'], true));

        return back();
    }

    private function send(Brand $brand, $mail): void
    {
        $email = $brand->user?->email;

        if (! $email) {
            return;
        }

        try {
            Mail::to($email)->send($mail);
        } catch (\Throwable $e) {
            Log::warning('Brand status email failed: '.$e->getMessage());
        }
    }
}