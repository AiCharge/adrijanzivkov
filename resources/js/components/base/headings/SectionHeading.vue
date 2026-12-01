<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';

interface Props {
    title: string;
    description?: string;
    linkLabel?: string;
    linkHref?: string;
}

withDefaults(defineProps<Props>(), {
    description: undefined,
    linkLabel: undefined,
    linkHref: undefined,
});
</script>

<template>
    <div class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
        <div class="max-w-2xl">
            <h2 class="heading">{{ title }}</h2>
            <p v-if="description" class="mt-4 text-lg leading-relaxed text-pretty text-soft">{{ description }}</p>
        </div>

        <Link
            v-if="linkLabel && linkHref"
            :href="linkHref"
            class="group hidden shrink-0 items-center gap-2 pb-1 text-[15px] font-medium text-leaf transition-colors hover:text-primary md:inline-flex"
        >
            {{ linkLabel }}
            <ArrowRight class="size-4 transition-transform duration-300 group-hover:translate-x-0.5" />
        </Link>
    </div>
</template>
