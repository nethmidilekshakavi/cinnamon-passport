<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({ brand: Object });

const b = props.brand;
const msg = useForm({ body: '' });
const sendMsg = () => msg.post(route('admin.brands.message', b.id), { preserveScroll: true, onSuccess: () => msg.reset() });
const when = (d) => new Date(d).toLocaleString('en-GB', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' });
const showDecline = ref(false);
const reason = ref('');
const busy = ref(false);

const badge = {
    pending: 'bg-amber-100 text-amber-800',
    approved: 'bg-green-100 text-green-800',
    declined: 'bg-red-100 text-red-700',
};

const url = (p) => '/storage/' + p;
const list = (v) => (Array.isArray(v) && v.length ? v.join(', ') : '-');
const val = (v) => (v === null || v === undefined || v === '' ? '-' : v);

const approve = () => {
    if (!confirm('Approve this brand? The seller will get an email.')) return;
    busy.value = true;
    router.post(route('admin.brands.approve', b.id), {}, { preserveScroll: true, onFinish: () => (busy.value = false) });
};

const decline = () => {
    if (reason.value.trim().length < 5) return;
    busy.value = true;
    router.post(route('admin.brands.decline', b.id), { reason: reason.value }, {
        preserveScroll: true,
        onSuccess: () => { showDecline.value = false; reason.value = ''; },
        onFinish: () => (busy.value = false),
    });
};

const rows = [
    ['Your brand', [
        ['Category', val(b.category)], ['Brand type', val(b.brand_type)], ['Tagline', val(b.tagline)],
        ['Year established', val(b.year_established)], ['About', val(b.description)],
    ]],
    ['Business and location', [
        ['Business type', val(b.business_type)], ['Registration number', val(b.business_reg_no)],
        ['Country', val(b.country)], ['District', val(b.district)], ['Address', val(b.address)], ['Postal code', val(b.postal_code)],
    ]],
    ['Contact', [
        ['Business email', val(b.business_email)], ['Phone', val(b.contact_phone)], ['WhatsApp', val(b.whatsapp)],
        ['Website', val(b.website)], ['Facebook', val(b.facebook_url)], ['Instagram', val(b.instagram_url)], ['LinkedIn', val(b.linkedin_url)],
    ]],
    ['Market and shipping', [
        ['Target markets', list(b.target_markets)], ['Shipping methods', list(b.shipping_methods)],
        ['Bulk orders', b.accepts_bulk ? 'Yes' : 'No'], ['MOQ', val(b.moq)],
    ]],
    ['Certifications and quality', [
        ['Certifications', list(b.certifications)], ['Quality standards', val(b.quality_description)],
    ]],
];
</script>

<template>
    <Head :title="b.name" />

    <AdminLayout>
        <Link :href="route('admin.brands.index', { status: b.status })" class="text-sm font-semibold text-[#14503A] hover:underline">&larr; Back to list</Link>

        <div class="mt-4 flex flex-wrap items-center gap-4">
            <div class="grid h-24 w-24 shrink-0 place-items-center overflow-hidden rounded-3xl bg-[#F4EBD3] ring-1 ring-black/5">
                <img v-if="b.logo_path" :src="url(b.logo_path)" alt="" class="h-full w-full object-cover" />
                <span v-else class="text-3xl font-bold text-[#B5832F]">{{ b.name.charAt(0) }}</span>
            </div>
            <div class="min-w-0 flex-1">
                <h1 class="text-3xl font-extrabold">{{ b.name }}</h1>
                <p class="text-sm text-[#14241B]/60">Owner: {{ b.user?.name }} &middot; {{ b.user?.email }}</p>
                <span class="mt-2 inline-block rounded-full px-3 py-1 text-xs font-bold capitalize" :class="badge[b.status]">{{ b.status }}</span>
            </div>
        </div>

        <div class="mt-6 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-black/5 sm:p-6">
            <p class="font-bold">Decision</p>
            <p v-if="b.status === 'declined' && b.decline_reason" class="mt-1 text-sm text-red-700">Declined reason: {{ b.decline_reason }}</p>

            <div class="mt-4 flex flex-wrap gap-3">
                <button type="button" :disabled="busy || b.status === 'approved'" @click="approve"
                    class="rounded-full bg-[#14503A] px-7 py-3 text-sm font-bold text-white shadow hover:bg-[#0B3B2C] disabled:opacity-40">Approve</button>
                <button type="button" :disabled="busy || b.status === 'declined'" @click="showDecline = !showDecline"
                    class="rounded-full border border-red-600 px-7 py-3 text-sm font-bold text-red-600 hover:bg-red-50 disabled:opacity-40">Decline</button>
            </div>

            <div v-if="showDecline" class="mt-4">
                <label class="text-sm font-semibold">Reason (the seller will read this in the email)</label>
                <textarea v-model="reason" rows="3" class="mt-1 block w-full rounded-xl border border-[#E8DFC9] px-4 py-3 text-sm focus:border-[#14503A] focus:ring-[#14503A]"
                    placeholder="For example: Please add a valid business registration number."></textarea>
                <button type="button" :disabled="busy || reason.trim().length < 5" @click="decline"
                    class="mt-3 rounded-full bg-red-600 px-7 py-3 text-sm font-bold text-white disabled:opacity-40">Send decline email</button>
            </div>
        </div>

        <section class="mt-6 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-black/5 sm:p-6">
            <h2 class="text-lg font-extrabold">Messages with the seller</h2>
            <p class="text-sm text-[#14241B]/55">Ask for more details. The seller gets an email and can reply here.</p>

            <ul v-if="b.messages?.length" class="mt-4 space-y-3">
                <li v-for="m in b.messages" :key="m.id" class="flex" :class="m.from_admin ? 'justify-end' : 'justify-start'">
                    <div class="max-w-[85%] rounded-2xl px-4 py-3 text-sm" :class="m.from_admin ? 'bg-[#14503A] text-white' : 'bg-[#F4EBD3]'">
                        <p class="whitespace-pre-line">{{ m.body }}</p>
                        <p class="mt-1 text-[11px] opacity-60">{{ m.from_admin ? 'You (admin)' : 'Seller' }} &middot; {{ when(m.created_at) }}</p>
                    </div>
                </li>
            </ul>
            <p v-else class="mt-4 text-sm text-[#14241B]/55">No messages yet.</p>

            <form @submit.prevent="sendMsg" class="mt-4">
                <textarea v-model="msg.body" rows="3" placeholder="For example: Please upload your business registration certificate."
                    class="block w-full rounded-xl border border-[#E8DFC9] px-4 py-3 text-sm focus:border-[#14503A] focus:ring-[#14503A]"></textarea>
                <p v-if="msg.errors.body" class="mt-1 text-sm text-red-600">{{ msg.errors.body }}</p>
                <button type="submit" :disabled="msg.processing || msg.body.trim().length < 2"
                    class="mt-3 rounded-full bg-[#14503A] px-7 py-3 text-sm font-bold text-white disabled:opacity-40">Send message</button>
            </form>
        </section>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section v-for="[title, items] in rows" :key="title" class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-black/5 sm:p-6">
                <h2 class="text-lg font-extrabold">{{ title }}</h2>
                <dl class="mt-3 space-y-2 text-sm">
                    <div v-for="[k, v] in items" :key="k" class="grid grid-cols-3 gap-2">
                        <dt class="font-semibold text-[#14241B]/60">{{ k }}</dt>
                        <dd class="col-span-2 break-words">{{ v }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-black/5 sm:p-6">
                <h2 class="text-lg font-extrabold">Certificate files</h2>
                <ul v-if="b.certificate_files?.length" class="mt-3 space-y-2 text-sm">
                    <li v-for="p in b.certificate_files" :key="p">
                        <a :href="url(p)" target="_blank" class="font-semibold text-[#14503A] underline">{{ p.split('/').pop() }}</a>
                    </li>
                </ul>
                <p v-else class="mt-3 text-sm text-[#14241B]/55">None uploaded.</p>
            </section>
        </div>

        <section class="mt-6 rounded-3xl bg-white p-5 shadow-sm ring-1 ring-black/5 sm:p-6">
            <h2 class="text-lg font-extrabold">Photos</h2>
            <img v-if="b.cover_path" :src="url(b.cover_path)" alt="" class="mt-3 aspect-[16/6] w-full rounded-2xl object-cover" />
            <div v-if="b.gallery?.length" class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                <img v-for="p in b.gallery" :key="p" :src="url(p)" alt="" class="aspect-square w-full rounded-2xl object-cover" />
            </div>
            <p v-if="!b.cover_path && !b.gallery?.length" class="mt-3 text-sm text-[#14241B]/55">No cover or gallery photos.</p>
        </section>
    </AdminLayout>
</template>