<script setup>
import { onMounted, ref } from 'vue';
import { Head } from '@inertiajs/vue3';

const props = defineProps({
    action: String,
    fields: Object,
    orderNumber: String,
});

const form = ref(null);

onMounted(() => {
    form.value?.submit();
});
</script>

<template>
    <Head title="Redirecting to PayHere" />
    <div class="grid min-h-screen place-items-center bg-[#FBF6EA] px-4 text-center">
        <div>
            <div class="mx-auto h-12 w-12 animate-spin rounded-full border-4 border-[#14503A]/20 border-t-[#14503A]"></div>
            <h1 class="mt-6 text-xl font-bold text-[#14241B]">Taking you to PayHere secure payment...</h1>
            <p class="mt-1 text-sm text-[#14241B]/60">Order {{ orderNumber }}</p>
            <form ref="form" :action="action" method="post" class="mt-6">
                <input v-for="(value, name) in fields" :key="name" type="hidden" :name="name" :value="value" />
                <button type="submit" class="rounded-full bg-[#14503A] px-8 py-3 font-bold text-white">Continue to PayHere</button>
            </form>
        </div>
    </div>
</template>