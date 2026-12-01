<script setup>
import { ref } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    password: '',
    password_confirmation: '',
});

const showPassword = ref(false);

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <Head title="Create account" />

    <div class="grid min-h-screen bg-[#FBF6EA] lg:grid-cols-2">
        <div class="relative hidden overflow-hidden p-14 text-white lg:flex lg:flex-col lg:justify-between [&>*]:relative [&>*]:z-10" style="background-image: url('/images/auth/side.jpg'), linear-gradient(135deg, #0B3B2C, #14503A 55%, #8A5427); background-size: cover; background-position: center;">
            <div style="position:absolute;inset:0;z-index:0;background:linear-gradient(180deg, rgba(11,59,44,0.80), rgba(11,59,44,0.50) 50%, rgba(11,59,44,0.88));"></div>
            <Link href="/" class="flex items-center gap-3">
                <span class="grid h-20 w-20 place-items-center overflow-hidden rounded-full bg-white ring-4 ring-[#E3B04B]/80">
                    <img src="/images/welcome/logo2.png" alt="" class="h-full w-full object-cover mix-blend-multiply" />
                </span>
                <span class="text-3xl font-extrabold tracking-tight">Cinnamon Trust</span>
            </Link>
            <div>
                <h2 class="text-5xl font-extrabold leading-tight text-[#E3B04B] xl:text-7xl">Join Cinnamon Trust</h2>
                <p class="mt-5 max-w-lg text-xl text-white/90 xl:text-2xl">
                    Create your account in a minute. We will send a welcome email to your inbox.
                </p>
            </div>
            <p class="text-sm text-white/60">Pure Ceylon cinnamon. Verified brands.</p>
        </div>

        <div class="flex items-center justify-center px-5 py-10">
            <div class="w-full max-w-md">
                <Link href="/" class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="grid h-11 w-11 place-items-center overflow-hidden rounded-full bg-white ring-2 ring-[#14503A]/40">
                        <img src="/images/welcome/logo2.png" alt="" class="h-full w-full object-cover mix-blend-multiply" />
                    </span>
                    <span class="text-lg font-bold text-[#14503A]">Cinnamon Trust</span>
                </Link>

                <div class="rounded-3xl bg-white p-7 shadow-xl ring-1 ring-[#14503A]/10 sm:p-9">
                    <h1 class="text-2xl font-extrabold text-[#14241B]">Create your account</h1>
                    <p class="mt-1 text-sm text-[#14241B]/60">Use a real email, we will send a welcome message there.</p>

                    <form @submit.prevent="submit" class="mt-6 space-y-5">
                        <div>
                            <label for="name" class="block text-sm font-semibold text-[#14241B]">Full name</label>
                            <input id="name" v-model="form.name" type="text" required autofocus autocomplete="name"
                                class="mt-1 w-full rounded-xl border border-[#14503A]/20 bg-[#FBF6EA]/50 px-4 py-3 text-[#14241B] focus:border-[#14503A] focus:ring-[#14503A]" />
                            <p v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</p>
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-semibold text-[#14241B]">Email</label>
                            <input id="email" v-model="form.email" type="email" required autocomplete="username"
                                class="mt-1 w-full rounded-xl border border-[#14503A]/20 bg-[#FBF6EA]/50 px-4 py-3 text-[#14241B] focus:border-[#14503A] focus:ring-[#14503A]" />
                            <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-semibold text-[#14241B]">Password</label>
                            <input id="password" v-model="form.password" :type="showPassword ? 'text' : 'password'" required autocomplete="new-password"
                                class="mt-1 w-full rounded-xl border border-[#14503A]/20 bg-[#FBF6EA]/50 px-4 py-3 text-[#14241B] focus:border-[#14503A] focus:ring-[#14503A]" />
                            <p v-if="form.errors.password" class="mt-1 text-sm text-red-600">{{ form.errors.password }}</p>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-[#14241B]">Confirm password</label>
                            <input id="password_confirmation" v-model="form.password_confirmation" :type="showPassword ? 'text' : 'password'" required autocomplete="new-password"
                                class="mt-1 w-full rounded-xl border border-[#14503A]/20 bg-[#FBF6EA]/50 px-4 py-3 text-[#14241B] focus:border-[#14503A] focus:ring-[#14503A]" />
                            <p v-if="form.errors.password_confirmation" class="mt-1 text-sm text-red-600">{{ form.errors.password_confirmation }}</p>
                        </div>

                        <label class="flex items-center gap-2 text-sm text-[#14241B]/80">
                            <input v-model="showPassword" type="checkbox" class="rounded border-[#14503A]/40 text-[#14503A] focus:ring-[#14503A]" />
                            Show passwords
                        </label>

                        <button type="submit" :disabled="form.processing"
                            class="w-full rounded-full bg-[#14503A] py-3 text-base font-bold text-white shadow transition hover:bg-[#0B3B2C] disabled:opacity-60">
                            Create account
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-[#14241B]/70">
                        Already have an account?
                        <Link :href="route('login')" class="font-bold text-[#14503A] hover:underline">Log in</Link>
                    </p>
                </div>
                <p class="mt-5 text-center text-sm"><Link href="/" class="text-[#14241B]/60 hover:underline">Back to home</Link></p>
            </div>
        </div>
    </div>
</template>