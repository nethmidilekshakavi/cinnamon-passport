<script setup>
import SellerLayout from '@/Layouts/SellerLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({ brand: Object, messages: { type: Array, default: () => [] } });

const reply = useForm({ body: '' });
const send = () => reply.post(route('seller.brand.message'), { preserveScroll: true, onSuccess: () => reply.reset() });
const when = (d) => new Date(d).toLocaleString('en-GB', { day: '2-digit', month: 'short', hour: '2-digit', minute: '2-digit' });
</script>

<template>
    <Head title="Application status" />

    <SellerLayout minimal>
        <div class="mx-auto max-w-2xl px-4 py-12">
            <div class="rounded-3xl bg-white p-8 text-center shadow-sm ring-1 ring-black/5 sm:p-10">
                <div class="mx-auto grid h-28 w-28 place-items-center overflow-hidden rounded-3xl bg-[#F4EBD3]">
                    <img v-if="brand.logo_path" :src="'/storage/' + brand.logo_path" alt="" class="h-full w-full object-cover" />
                    <span v-else class="text-4xl font-bold text-[#B5832F]">{{ brand.name.charAt(0) }}</span>
                </div>

                <template v-if="brand.status === 'declined'">
                    <h1 class="mt-6 text-3xl font-extrabold">We need a few changes</h1>
                    <p class="mt-2 text-[#14241B]/70">Your application for <strong>{{ brand.name }}</strong> was not approved yet.</p>
                    <p v-if="brand.decline_reason" class="mt-4 rounded-2xl bg-amber-50 px-5 py-4 text-left text-sm"><strong>Reason:</strong> {{ brand.decline_reason }}</p>
                    <Link :href="route('seller.brand.edit')" class="mt-6 inline-block rounded-full bg-[#14503A] px-8 py-3 font-bold text-white hover:bg-[#0B3B2C]">Edit details and send again</Link>
                </template>

                <template v-else>
                    <h1 class="mt-6 text-3xl font-extrabold">Application received</h1>
                    <p class="mt-2 text-[#14241B]/70">Thank you! The Cinnamon Trust team is checking the details of <strong>{{ brand.name }}</strong>.</p>
                    <p class="mt-2 text-[#14241B]/70">When your brand is approved, we will send you an email and you can start adding products.</p>
                    <div class="mt-6 inline-flex items-center gap-2 rounded-full bg-amber-100 px-5 py-2 text-sm font-bold text-amber-800">
                        <span class="h-2 w-2 animate-pulse rounded-full bg-amber-500"></span> Waiting for approval
                    </div>
                    <div class="mt-6">
                        <Link :href="route('seller.brand.edit')" class="text-sm font-semibold text-[#14503A] underline">Change my details</Link>
                    </div>
                </template>
            </div>

            <div class="mt-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5 sm:p-8">
                <h2 class="text-lg font-extrabold">Messages from Cinnamon Trust</h2>
                <ul v-if="messages.length" class="mt-4 space-y-3">
                    <li v-for="m in messages" :key="m.id" class="flex" :class="m.from_admin ? 'justify-start' : 'justify-end'">
                        <div class="max-w-[85%] rounded-2xl px-4 py-3 text-sm" :class="m.from_admin ? 'bg-[#F4EBD3]' : 'bg-[#14503A] text-white'">
                            <p class="whitespace-pre-line">{{ m.body }}</p>
                            <p class="mt-1 text-[11px] opacity-60">{{ m.from_admin ? 'Cinnamon Trust' : 'You' }} &middot; {{ when(m.created_at) }}</p>
                        </div>
                    </li>
                </ul>
                <p v-else class="mt-3 text-sm text-[#14241B]/55">No messages yet. If we need more details, you will see our message here and get an email.</p>

                <form @submit.prevent="send" class="mt-4">
                    <textarea v-model="reply.body" rows="3" placeholder="Write a message to the Cinnamon Trust team..."
                        class="block w-full rounded-xl border border-[#E8DFC9] px-4 py-3 text-sm focus:border-[#14503A] focus:ring-[#14503A]"></textarea>
                    <p v-if="reply.errors.body" class="mt-1 text-sm text-red-600">{{ reply.errors.body }}</p>
                    <button type="submit" :disabled="reply.processing || reply.body.trim().length < 2"
                        class="mt-3 rounded-full bg-[#14503A] px-7 py-3 text-sm font-bold text-white disabled:opacity-40">Send message</button>
                </form>
            </div>
        </div>
    </SellerLayout>
</template>