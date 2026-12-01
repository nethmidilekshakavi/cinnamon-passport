<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const user = usePage().props.auth.user;
</script>

<template>
    <div class="min-h-screen bg-[#FFF8E7] text-[#14241B]">
        <header class="bg-[#14503A] text-white">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4">
                <Link :href="route('admin.brands.index')" class="flex items-center gap-3">
                    <img src="/images/welcome/logo2.png" alt="" class="h-9 w-9 rounded-full bg-white object-contain" onerror="this.style.display='none'" />
                    <span>
                        <span class="block text-lg font-extrabold leading-tight">Cinnamon Trust</span>
                        <span class="block text-xs font-semibold text-[#E3B04B]">Owner / Admin</span>
                    </span>
                </Link>
                <div class="flex items-center gap-3 text-sm">
                    <Link :href="route('market.index')" class="hidden hover:text-[#E3B04B] sm:block">Marketplace</Link>
                    <span class="hidden text-white/70 sm:block">{{ user.name }}</span>
                    <Link :href="route('logout')" method="post" as="button" class="rounded-full border border-white/40 px-4 py-1.5 font-semibold hover:bg-white/10">Log out</Link>
                </div>
            </div>
        </header>
        <main class="mx-auto max-w-6xl px-4 py-8">
            <slot />
        </main>
    </div>
</template>