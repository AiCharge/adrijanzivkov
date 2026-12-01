<script setup lang="ts">
import { show as donationShow } from '@/actions/App/Http/Controllers/DonationNeedController';
import type { DonationNeedInterface } from '@/interfaces/donation-need-interface';
import { formatAmount, stripHtml } from '@/lib/format';
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';

interface Props {
    donationNeed: DonationNeedInterface;
}

defineProps<Props>();
</script>

<template>
    <Link
        :href="donationShow.url(donationNeed.id)"
        class="group flex h-full flex-col rounded-3xl bg-white p-3 ring-1 ring-ink/10 transition duration-300 hover:ring-ink/25"
    >
        <div class="aspect-3/2 overflow-hidden rounded-2xl bg-mist">
            <img
                :src="donationNeed.image_url || ''"
                :alt="donationNeed.title"
                loading="lazy"
                class="size-full object-cover transition-transform duration-700 ease-(--ease-soft) group-hover:scale-[1.03]"
            />
        </div>
        <div class="flex flex-1 flex-col p-4 pt-5">
            <h3 class="text-xl leading-snug font-semibold tracking-[-0.02em]">{{ donationNeed.title }}</h3>
            <p class="mt-2 line-clamp-3 flex-1 leading-relaxed text-soft">{{ stripHtml(donationNeed.description) }}</p>
            <div class="mt-6 flex items-center justify-between gap-4">
                <span class="text-lg font-semibold tracking-[-0.02em] tabular-nums">{{ formatAmount(donationNeed.needed_amount) }} МКД</span>
                <span
                    class="inline-flex items-center gap-2 rounded-xl bg-primary px-4 py-2.5 text-[15px] font-medium text-white transition-colors group-hover:bg-primary-hover"
                >
                    Донирај
                    <ArrowRight class="size-4 transition-transform duration-300 group-hover:translate-x-0.5" />
                </span>
            </div>
        </div>
    </Link>
</template>
