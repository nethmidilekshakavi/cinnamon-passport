<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({ brand: Object, seller: String, sellerId: String, approvedAt: String });

const print = () => window.print();
</script>

<template>
    <Head title="Seller welcome card" />

    <div class="min-h-screen bg-[#FFF8E7] px-4 py-8">
        <div class="mx-auto mb-6 flex max-w-3xl flex-wrap items-center justify-between gap-3 print:hidden">
            <Link :href="route('seller.dashboard')" class="text-sm font-semibold text-[#14503A] hover:underline">&larr; Seller area</Link>
            <button type="button" @click="print" class="rounded-full bg-[#14503A] px-8 py-3 text-sm font-bold text-white shadow hover:bg-[#0B3B2C]">Print welcome card</button>
        </div>

        <div class="card mx-auto max-w-3xl overflow-hidden rounded-3xl border-[6px] border-[#E3B04B] bg-white shadow-xl">
            <div class="head bg-[#14503A] px-8 py-6 text-center text-white">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-[#E3B04B]">Cinnamon Trust</p>
                <h1 class="mt-2 text-3xl font-extrabold sm:text-4xl">Welcome, verified seller!</h1>
            </div>

            <div class="px-8 py-8 text-center">
                <div class="mx-auto grid h-32 w-32 place-items-center overflow-hidden rounded-3xl bg-[#F4EBD3] ring-1 ring-black/10">
                    <img v-if="brand.logo_path" :src="'/storage/' + brand.logo_path" alt="" class="h-full w-full object-cover" />
                    <span v-else class="text-5xl font-bold text-[#B5832F]">{{ brand.name.charAt(0) }}</span>
                </div>

                <h2 class="mt-5 text-3xl font-extrabold text-[#14503A]">{{ brand.name }}</h2>
                <p v-if="brand.tagline" class="mt-1 italic text-[#14241B]/70">{{ brand.tagline }}</p>

                <p class="mx-auto mt-5 max-w-xl text-[#14241B]/80">
                    This brand has been reviewed and approved by the Cinnamon Trust team. You are now part of a trusted marketplace for genuine Ceylon cinnamon.
                </p>

                <dl class="mx-auto mt-6 grid max-w-xl grid-cols-2 gap-4 text-left text-sm sm:grid-cols-4">
                    <div><dt class="font-semibold text-[#14241B]/50">Seller</dt><dd class="font-bold">{{ seller }}</dd></div>
                    <div><dt class="font-semibold text-[#14241B]/50">Seller ID</dt><dd class="font-bold">{{ sellerId }}</dd></div>
                    <div><dt class="font-semibold text-[#14241B]/50">Location</dt><dd class="font-bold">{{ brand.district }}, {{ brand.country }}</dd></div>
                    <div><dt class="font-semibold text-[#14241B]/50">Approved on</dt><dd class="font-bold">{{ approvedAt }}</dd></div>
                </dl>

                <div class="mt-8 flex items-end justify-between gap-6 text-sm">
                    <div class="text-left">
                        <div class="w-44 border-b border-[#14241B]/40"></div>
                        <p class="mt-1 text-[#14241B]/60">Cinnamon Trust team</p>
                    </div>
                    <p class="text-right text-xs text-[#14241B]/50">31/3 Jayasinha Mawatha, Beruwala<br />cinnamontrust.lk@gmail.com</p>
                </div>
            </div>
        </div>
    </div>
</template>

<style>
@page { size: A4 landscape; margin: 10mm; }
@media print {
    body { background: #ffffff !important; }
    .fixed { display: none !important; }
    .card, .head { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
}
</style>