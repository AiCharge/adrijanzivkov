<script setup lang="ts">
import HomeController from '@/actions/App/Http/Controllers/HomeController';
import AppContainer from '@/components/base/containers/AppContainer.vue';
import type { DonationNeedInterface } from '@/interfaces/donation-need-interface';
import DefaultLayout from '@/layouts/DefaultLayout.vue';
import { formatAmount } from '@/lib/format';
import { Head, Link } from '@inertiajs/vue3';

interface Props {
    donationNeed: DonationNeedInterface;
}

defineProps<Props>();

defineOptions({
    layout: DefaultLayout,
});
</script>

<template>
    <Head :title="donationNeed.title" />

    <div class="py-10 md:py-16">
        <AppContainer>
            <Link
                :href="HomeController.url() + '#donations'"
                class="group inline-flex animate-rise items-center gap-2 text-[15px] text-soft transition-colors hover:text-ink"
            >
                <svg
                    class="h-4 w-4 transition-transform duration-300 group-hover:-translate-x-1"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m6 6-6-6 6-6" />
                </svg>
                Назад кон донации
            </Link>

            <div class="mt-10 grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-start lg:gap-12">
                <div class="order-2 flex flex-col gap-8 lg:order-1 lg:col-span-7">
                    <div class="animate-rise overflow-hidden rounded-3xl bg-mist [animation-delay:80ms]">
                        <img :src="donationNeed.image_url || ''" :alt="donationNeed.title" class="w-full animate-zoom-out object-cover" />
                    </div>

                    <div class="flex flex-col gap-4">
                        <h1 class="heading-display">
                            {{ donationNeed.title }}
                        </h1>
                    </div>

                    <div v-reveal class="border-t border-ink/10 pt-8">
                        <h2 class="mb-5 text-2xl font-semibold tracking-[-0.03em]">За оваа потреба</h2>
                        <div class="prose-content" v-html="donationNeed.description"></div>
                    </div>
                </div>

                <aside class="order-1 animate-rise [animation-delay:160ms] lg:sticky lg:top-28 lg:order-2 lg:col-span-5">
                    <div class="overflow-hidden rounded-3xl bg-white ring-1 ring-ink/10">
                        <div class="bg-[#04321d] px-7 py-7">
                            <p class="text-white/70">Потребен износ</p>
                            <p class="mt-1 text-4xl font-semibold tracking-[-0.04em] text-white tabular-nums">
                                {{ formatAmount(donationNeed.needed_amount) }}
                                <span class="text-xl font-semibold text-white/70">МКД</span>
                            </p>
                        </div>

                        <div class="p-7">
                            <div v-if="donationNeed.sticky_content" class="prose-content prose-content-sm" v-html="donationNeed.sticky_content"></div>

                            <p v-else class="leading-relaxed text-soft">
                                Секоја донација, колку и да е мала, прави разлика. Благодариме на вашата поддршка и несебичност.
                            </p>
                        </div>
                    </div>
                </aside>
            </div>
        </AppContainer>
    </div>
</template>
