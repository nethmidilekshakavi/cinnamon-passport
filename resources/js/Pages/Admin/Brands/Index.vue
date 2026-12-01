<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({ brands: Array, status: String, counts: Object });

const tabs = [
    { key: 'pending', label: 'Waiting for approval' },
    { key: 'approved', label: 'Approved' },
    { key: 'declined', label: 'Declined' },
];

const badge = {
    pending: 'bg-amber-100 text-amber-800',
    approved: 'bg-green-100 text-green-800',
    declined: 'bg-red-100 text-red-700',
};

const date = (d) => new Date(d).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
</script>

<template>
    <Head title="Brand approvals" />

    <AdminLayout>
        <h1 class="text-3xl font-extrabold">Brand approvals</h1>
        <p class="mt-1 text-sm text-[#14241B]/60">Check each seller's details, then approve or decline. The seller gets an email either way.</p>

        <div class="mt-6 flex flex-wrap gap-2">
            <Link v-for="t in tabs" :key="t.key" :href="route('admin.brands.index', { status: t.key })"
                class="rounded-full px-5 py-2 text-sm font-bold transition"
                :class="status === t.key ? 'bg-[#14503A] text-white' : 'bg-white text-[#14241B] ring-1 ring-black/10 hover:ring-[#14503A]'">
                {{ t.label }}
                <span class="ml-1 rounded-full bg-[#E3B04B] px-2 py-0.5 text-xs text-[#14241B]">{{ counts[t.key] }}</span>
            </Link>
        </div>

        <div class="mt-6 overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-black/5">
            <p v-if="!brands.length" class="p-10 text-center text-[#14241B]/55">No brands here.</p>

            <ul v-else class="divide-y divide-black/5">
                <li v-for="b in brands" :key="b.id" class="flex flex-wrap items-center gap-4 p-4 sm:p-5">
                    <div class="grid h-14 w-14 shrink-0 place-items-center overflow-hidden rounded-2xl bg-[#F4EBD3]">
                        <img v-if="b.logo_path" :src="'/storage/' + b.logo_path" alt="" class="h-full w-full object-cover" />
                        <span v-else class="text-xl font-bold text-[#B5832F]">{{ b.name.charAt(0) }}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-bold">{{ b.name }}</p>
                        <p class="truncate text-sm text-[#14241B]/60">{{ b.user?.name }} &middot; {{ b.user?.email }}</p>
                        <p class="text-xs text-[#14241B]/50">{{ b.district }}, {{ b.country }} &middot; applied {{ date(b.created_at) }}</p>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-bold capitalize" :class="badge[b.status]">{{ b.status }}</span>
                    <Link :href="route('admin.brands.show', b.id)" class="rounded-full bg-[#14503A] px-5 py-2 text-sm font-bold text-white hover:bg-[#0B3B2C]">Review</Link>
                </li>
            </ul>
        </div>
    </AdminLayout>
</template>