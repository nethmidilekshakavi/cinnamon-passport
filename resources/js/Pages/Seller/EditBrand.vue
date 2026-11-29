<script setup>
import SellerLayout from '@/Layouts/SellerLayout.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({ brand: Object, districts: Array });

const form = useForm({
    _method: 'put',
    name: props.brand.name ?? '',
    description: props.brand.description ?? '',
    district: props.brand.district ?? '',
    address: props.brand.address ?? '',
    contact_phone: props.brand.contact_phone ?? '',
    website: props.brand.website ?? '',
    logo: null,
    remove_logo: false,
});

const preview = ref(null);
const pickLogo = (e) => {
    const file = e.target.files[0] ?? null;
    form.logo = file;
    form.remove_logo = false;
    preview.value = file ? URL.createObjectURL(file) : null;
};

const shownLogo = computed(() => {
    if (preview.value) return preview.value;
    if (form.remove_logo) return null;
    return props.brand.logo_path ? '/storage/' + props.brand.logo_path : null;
});

const submit = () => {
    form.transform((d) => ({ ...d, remove_logo: d.remove_logo ? 1 : 0 })).post(route('seller.brand.update'), {
        forceFormData: true,
        preserveScroll: true,
        onSuccess: () => {
            form.logo = null;
            form.remove_logo = false;
            preview.value = null;
        },
    });
};

const field = 'mt-1 block w-full rounded-xl border border-[#E8DFC9] bg-white px-4 py-3 text-sm shadow-sm focus:border-[#14503A] focus:ring-[#14503A]';
</script>

<template>
    <Head title="Brand profile" />

    <SellerLayout>
        <div class="mx-auto max-w-4xl px-4 py-8 sm:py-12">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wider text-[#B5832F]">Seller area</p>
                    <h1 class="mt-1 text-3xl font-extrabold">Brand profile</h1>
                    <p class="mt-1 text-sm text-[#14241B]/60">This is what buyers see on your public page and products.</p>
                </div>
                <Link :href="route('market.brand', brand.slug)" class="rounded-full border-2 border-[#14503A] px-5 py-2 text-sm font-semibold text-[#14503A] hover:bg-[#14503A] hover:text-white">
                    View my public page
                </Link>
            </div>

            <form @submit.prevent="submit" class="mt-8 space-y-8 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-black/5 sm:p-9">
                <!-- Logo -->
                <section>
                    <h2 class="text-lg font-bold">Logo</h2>
                    <div class="mt-4 flex flex-wrap items-center gap-5">
                        <span class="grid h-28 w-28 place-items-center overflow-hidden rounded-2xl bg-[#F3EBD8] text-4xl font-extrabold text-[#6B4E16] ring-1 ring-black/5">
                            <img v-if="shownLogo" :src="shownLogo" alt="" class="h-full w-full object-cover" />
                            <template v-else>{{ (form.name || '?').charAt(0).toUpperCase() }}</template>
                        </span>
                        <div class="space-y-3">
                            <input type="file" accept="image/png,image/jpeg,image/webp" @change="pickLogo"
                                class="text-sm file:mr-3 file:rounded-full file:border-0 file:bg-[#0B3B2C] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white" />
                            <p class="text-xs text-[#14241B]/60">JPG, PNG or WebP, up to 2 MB.</p>
                            <label v-if="brand.logo_path && !form.logo" class="flex items-center gap-2 text-sm">
                                <input type="checkbox" v-model="form.remove_logo" class="rounded border-gray-300" />
                                Remove my current logo
                            </label>
                        </div>
                    </div>
                    <InputError class="mt-2" :message="form.errors.logo" />
                </section>

                <section class="space-y-4">
                    <h2 class="text-lg font-bold">Your brand</h2>
                    <div>
                        <label for="name" class="text-sm font-semibold">Brand name</label>
                        <input id="name" v-model="form.name" type="text" required :class="field" />
                        <InputError class="mt-2" :message="form.errors.name" />
                    </div>
                    <div>
                        <label for="description" class="text-sm font-semibold">About your brand</label>
                        <textarea id="description" v-model="form.description" rows="5" :class="field"></textarea>
                        <InputError class="mt-2" :message="form.errors.description" />
                    </div>
                </section>

                <section class="space-y-4">
                    <h2 class="text-lg font-bold">Where you are</h2>
                    <div>
                        <label for="district" class="text-sm font-semibold">District</label>
                        <select id="district" v-model="form.district" required :class="field">
                            <option v-for="d in districts" :key="d" :value="d">{{ d }}</option>
                        </select>
                        <InputError class="mt-2" :message="form.errors.district" />
                    </div>
                    <div>
                        <label for="address" class="text-sm font-semibold">Address <span class="font-normal text-[#14241B]/50">(optional)</span></label>
                        <input id="address" v-model="form.address" type="text" :class="field" />
                        <InputError class="mt-2" :message="form.errors.address" />
                    </div>
                </section>

                <section>
                    <h2 class="text-lg font-bold">How buyers can reach you</h2>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="contact_phone" class="text-sm font-semibold">Contact phone <span class="font-normal text-[#14241B]/50">(optional)</span></label>
                            <input id="contact_phone" v-model="form.contact_phone" type="text" placeholder="+94 77 123 4567" :class="field" />
                            <InputError class="mt-2" :message="form.errors.contact_phone" />
                        </div>
                        <div>
                            <label for="website" class="text-sm font-semibold">Website <span class="font-normal text-[#14241B]/50">(optional)</span></label>
                            <input id="website" v-model="form.website" type="url" placeholder="https://" :class="field" />
                            <InputError class="mt-2" :message="form.errors.website" />
                        </div>
                    </div>
                </section>

                <div class="flex flex-wrap items-center gap-4">
                    <button type="submit" :disabled="form.processing"
                        class="rounded-full bg-[#14503A] px-10 py-4 font-bold text-white shadow-lg transition hover:bg-[#0B3B2C] disabled:opacity-60">
                        {{ form.processing ? 'Saving...' : 'Save changes' }}
                    </button>
                    <p v-if="form.recentlySuccessful" class="text-sm font-semibold text-[#14503A]">Saved.</p>
                </div>
            </form>
        </div>
    </SellerLayout>
</template>