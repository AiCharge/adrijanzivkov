<script setup lang="ts">
import { Link } from '@inertiajs/vue3';

interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

interface Props {
    links: PaginationLink[];
}

defineProps<Props>();
</script>

<template>
    <nav class="mt-14 flex items-center justify-center">
        <div class="flex flex-wrap items-center justify-center gap-1.5">
            <template v-for="link in links" :key="link.label">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    :class="link.active ? 'bg-primary text-white ring-primary' : 'text-ink ring-ink/10 hover:ring-ink/30'"
                    class="min-w-10 rounded-xl px-4 py-2 text-center text-sm font-medium ring-1 transition duration-200"
                    ><span v-html="link.label"></span
                ></Link>
                <span v-else class="min-w-10 cursor-not-allowed rounded-xl px-4 py-2 text-center text-sm font-medium text-faint"
                    ><span v-html="link.label"></span
                ></span>
            </template>
        </div>
    </nav>
</template>
