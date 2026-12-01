<script setup>
import SellerLayout from '@/Layouts/SellerLayout.vue';
import BrandForm from '@/Components/Seller/BrandForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({ brand: Object, options: Object });
</script>

<template>
    <Head title="Brand profile" />

    <SellerLayout>
        <div class="mx-auto max-w-4xl px-4 py-8 sm:py-10">
            <p class="text-sm font-semibold uppercase tracking-wider text-[#B5832F]">Seller area</p>
            <h1 class="mt-1 text-3xl font-extrabold">Brand profile</h1>
            <p class="mt-1 text-sm text-[#14241B]/60">Change your brand details, contact information and photos. Click a step to jump to it.</p>

            <div class="mt-6">
                <BrandForm mode="edit" :brand="brand" :options="options" />
            </div>
        </div>
    </SellerLayout>
</template>