<script setup>
import { Link } from '@inertiajs/vue3';

const year = new Date().getFullYear();
</script>

<template>
    <footer class="bg-[#082A20] text-white">
        <div class="mx-auto max-w-6xl px-4 py-12">
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-1">
                    <div class="flex items-center gap-3">
                        <span class="grid h-14 w-14 place-items-center overflow-hidden rounded-full bg-white ring-2 ring-[#E3B04B]/70">
                            <img src="/images/welcome/logo2.png" alt="" class="h-full w-full object-cover mix-blend-multiply" />
                        </span>
                        <span class="text-xl font-extrabold">Cinnamon Trust</span>
                    </div>
                    <p class="mt-4 text-sm leading-relaxed text-white/70">
                        A marketplace where Sri Lankan cinnamon brands meet buyers around the world.
                    </p>
                </div>

                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-[#E3B04B]">Explore</h4>
                    <ul class="mt-4 space-y-2 text-sm text-white/75">
                        <li><Link :href="route('market.index')" class="hover:text-[#E3B04B]">Marketplace</Link></li>
                        <li><Link :href="route('about')" class="hover:text-[#E3B04B]">About us</Link></li>
                        <li><Link :href="route('seller.create')" class="hover:text-[#E3B04B]">Sell on Cinnamon Trust</Link></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-[#E3B04B]">What you can buy</h4>
                    <ul class="mt-4 space-y-2 text-sm text-white/75">
                        <li>Cinnamon sticks</li>
                        <li>Cinnamon powder</li>
                        <li>Cinnamon tea</li>
                        <li>Oil, balm and perfume</li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-[#E3B04B]">Contact</h4>
                    <ul class="mt-4 space-y-2 text-sm text-white/75">
                        <li><a href="mailto:cinnamontrust.lk@gmail.com" class="hover:text-[#E3B04B]">cinnamontrust.lk@gmail.com</a></li>
                        <li>31/3, Jayasinha Mawatha,</li>
                        <li>Beruwala, Sri Lanka</li>
                        <li><a href="tel:+94772728738" class="hover:text-[#E3B04B]">077 272 8738</a></li>
                        <li><a href="tel:+94707728738" class="hover:text-[#E3B04B]">070 772 8738</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col gap-2 border-t border-white/10 pt-6 text-xs text-white/55 sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ year }} Cinnamon Trust. A final-year student project, Canterbury Christ Church University (Saegis Campus).</p>
                <p>Prototype: sample data, payments in test mode.</p>
            </div>
        </div>
    </footer>
</template>