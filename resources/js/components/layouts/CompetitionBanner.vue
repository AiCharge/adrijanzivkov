<script setup lang="ts">
import { create as competition } from '@/actions/App/Http/Controllers/CompetitionApplicationController';
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';

/** Points to the competition until its day is over. */
const isShown = new Date() < new Date('2026-12-23T00:00:00+01:00');
</script>

<template>
    <Link
        v-if="isShown"
        :href="competition.url()"
        class="group flex items-center justify-center gap-2 bg-[#04321d] px-4 py-2.5 pt-[calc(env(safe-area-inset-top)+0.625rem)] text-center text-sm text-white"
    >
        <span><span class="font-medium text-mint">22 декември:</span> Натпревар за идеи на млади, во чест на Адријан</span>
        <ArrowRight class="size-4 shrink-0 transition-transform duration-300 group-hover:translate-x-0.5" />
    </Link>
</template>
