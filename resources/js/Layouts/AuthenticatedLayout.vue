<script setup>
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import LanguageSwitcher from '@/Components/LanguageSwitcher.vue';
import { useI18n } from '@/i18n';
import UserAvatar from '@/Components/UserAvatar.vue';

const { t, locale } = useI18n();
const page = usePage();
const user = computed(() => page.props.auth.user);
const study = computed(() => page.props.study);
const menuOpen = ref(false);

const links = computed(() => {
    void page.url; // recompute on every navigation
    if (page.props.isSeller) {
        return [
            { label: 'Seller area', href: route('seller.dashboard'), active: route().current('seller.dashboard') },
            { label: 'Products', href: route('seller.products.index'), active: route().current('seller.products.*') },
            { label: 'Orders', href: route('seller.orders.index'), active: route().current('seller.orders.*') },
            { label: 'Brand profile', href: route('seller.brand.edit'), active: route().current('seller.brand.*') },
        ];
    }
    if (user.value.role === 'collector') {
        return [{ label: t('nav.collectorArea'), href: route('collector.home'), active: route().current('collector.home') }];
    }
    if (user.value.role === 'buyer') {
        return [{ label: t('nav.buyerArea'), href: route('buyer.home'), active: route().current('buyer.home') }];
    }
    return [
        { label: t('nav.myBatches'), href: route('batches.index'), active: route().current('batches.index') },
        { label: t('nav.newBatch'), href: route('batches.create'), active: route().current('batches.create') },
    ];
});
</script>

<template>
    <div class="min-h-screen">
        <nav class="cin-topbar">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
                <div class="flex items-center gap-8">
                                        <Link :href="route('dashboard')" class="flex items-center gap-2.5 text-white">
                                            <span class="grid h-9 w-9 shrink-0 place-items-center overflow-hidden rounded-full bg-white">
                                                <img src="/images/welcome/logo2.png" alt="" width="36" height="36" class="h-9 w-9 object-cover mix-blend-multiply" />
                                            </span>
                                            <span class="font-display text-lg font-bold">Cinnamon Trust</span>
                                        </Link>

                    <div class="hidden gap-6 sm:flex">
                        <Link
                            v-for="(l, i) in links"
                            :key="i"
                            :href="l.href"
                            class="cin-navlink"
                            :class="{ 'cin-navlink-active': l.active }"
                        >
                            {{ l.label }}
                        </Link>
                    </div>
                </div>

                <div class="hidden items-center gap-5 sm:flex">
                    <LanguageSwitcher />

                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button type="button" class="cin-navlink flex items-center gap-2">
                                <UserAvatar :user="user" :size="28" />
                                {{ user.name }}
                            </button>
                        </template>
                        <template #content>
                            <DropdownLink :href="route('profile.edit')">{{ t('nav.profile') }}</DropdownLink>
                            <DropdownLink :href="route('logout')" method="post" as="button">{{ t('nav.logout') }}</DropdownLink>
                        </template>
                    </Dropdown>
                </div>

                <button type="button" class="cin-navlink sm:hidden" @click="menuOpen = !menuOpen">
                    {{ menuOpen ? t('nav.close') : t('nav.menu') }}
                </button>
            </div>

            <div v-show="menuOpen" class="flex flex-col items-start gap-3 border-t border-white/15 px-4 pb-4 pt-3 sm:hidden">
                <LanguageSwitcher />
                <Link
                    v-for="(l, i) in links"
                    :key="i"
                    :href="l.href"
                    class="cin-navlink"
                    :class="{ 'cin-navlink-active': l.active }"
                >
                    {{ l.label }}
                </Link>
                <Link :href="route('profile.edit')" class="cin-navlink">{{ t('nav.profile') }}</Link>
                <Link :href="route('logout')" method="post" as="button" class="cin-navlink">{{ t('nav.logout') }}</Link>
            </div>
        </nav>

        <!-- Usability study: shown on every page while a timed trial is running -->
                <div v-if="study" class="border-b border-amber-300 bg-amber-50">
                    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6">
                        <div class="text-sm">
                            <p class="font-semibold text-amber-900">
                                {{ t('study.banner.title') }} · {{ study.participant }} ·
                                {{ study.channel === 'sms' ? t('study.banner.useSms') : t('study.banner.useApp') }}
                            </p>
                            <p>{{ study.text[locale] ?? study.text.en }}</p>
                        </div>
                        <div class="flex gap-2">
                            <Link
                                :href="study.channel === 'sms' ? route('sms.index') : route('batches.create')"
                                class="cin-btn !px-3 !py-1 text-xs"
                            >
                                {{ study.channel === 'sms' ? t('study.banner.goSms') : t('study.banner.goApp') }}
                            </Link>
                            <Link
                                :href="route('study.giveup', study.id)"
                                method="post"
                                as="button"
                                class="rounded border border-amber-400 px-3 py-1 text-xs"
                            >
                                {{ t('study.banner.giveUp') }}
                            </Link>
                        </div>
                    </div>
                </div>

        <header v-if="$slots.header" class="cin-pagehead">
            <div class="mx-auto max-w-6xl px-4 py-5 sm:px-6">
                <slot name="header" />
            </div>
        </header>

        <main>
            <slot />
        </main>
    </div>
</template>
