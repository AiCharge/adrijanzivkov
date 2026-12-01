<script setup lang="ts">
import { show as newsShow } from '@/actions/App/Http/Controllers/NewsController';
import type { NewsInterface } from '@/interfaces/news-interface';
import dayjs from '@/lib/dayjs';
import { Link } from '@inertiajs/vue3';

interface Props {
    news: NewsInterface;
    large?: boolean;
}

withDefaults(defineProps<Props>(), { large: false });
</script>

<template>
    <Link :href="newsShow.url({ news: news.slug })" class="group block">
        <div class="overflow-hidden rounded-2xl bg-mist" :class="large ? 'aspect-4/3 sm:rounded-3xl' : 'aspect-3/2'">
            <img
                :src="news.main_image_url || ''"
                :alt="news.title"
                loading="lazy"
                class="size-full object-cover transition-transform duration-700 ease-(--ease-soft) group-hover:scale-[1.03]"
            />
        </div>
        <p class="mt-5 text-sm text-soft">{{ dayjs(news.created_at).format('D MMMM YYYY') }}</p>
        <h3
            class="mt-1.5 leading-snug font-semibold tracking-[-0.02em] text-balance transition-colors duration-300 group-hover:text-leaf"
            :class="large ? 'text-2xl sm:text-3xl' : 'line-clamp-2 text-xl'"
        >
            {{ news.title }}
        </h3>
        <p class="mt-2 leading-relaxed text-soft" :class="large ? 'line-clamp-3 max-w-xl sm:text-lg' : 'line-clamp-2'">
            {{ news.short_description }}
        </p>
    </Link>
</template>
