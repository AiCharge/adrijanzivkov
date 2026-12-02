<script setup lang="ts">
import { index as newsIndex } from '@/actions/App/Http/Controllers/NewsController';
import AppContainer from '@/components/base/containers/AppContainer.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
import { TransitionPresets, useElementVisibility, usePreferredReducedMotion, useTransition, whenever } from '@vueuse/core';
import { computed, ref } from 'vue';

/** What the foundation has done so far: the numbers count up once they are on screen. */
const numbers = ref<HTMLElement | null>(null);
const isVisible = useElementVisibility(numbers, { threshold: 0.4 });
const motion = usePreferredReducedMotion();
const target = ref(0);
const progress = useTransition(target, { duration: 1600, transition: TransitionPresets.easeOutCubic });

whenever(isVisible, () => (target.value = 1), { immediate: true });

const shown = computed(() => (motion.value === 'reduce' ? 1 : progress.value));

const stats = [
    { value: 500, label: 'пакетчиња за децата од Чешиново-Облешево' },
    { value: 12, label: 'училишта и градинки каде ги доставивме' },
    { value: 10, label: 'семејства со полна трпеза на Бадник' },
    { value: 9, label: 'акции за една година' },
];

const photos = [
    {
        src: '/images/pages/home/actions/presents.jpg',
        alt: 'Новогодишни пакетчиња под елка',
        caption: 'Пакетчиња за роденденот на Адријан',
        position: '50% 80%',
    },
    {
        src: '/images/pages/home/actions/food.jpg',
        alt: 'Пакети со храна подготвени за семејствата',
        caption: 'Бадник, храна за 10 семејства',
        position: '50% 50%',
    },
    {
        src: '/images/pages/home/actions/easter.jpg',
        alt: 'Волонтери на фондацијата со семејство на Велигден',
        caption: 'Велигден со семејствата',
        position: '50% 40%',
    },
    { src: '/images/pages/home/actions/beds.jpg', alt: 'Волонтери носат кревети во дом', caption: 'Кревети за мирен сон', position: '50% 55%' },
];
</script>

<template>
    <section class="bg-mist">
        <AppContainer class="py-16 md:py-24 lg:py-32">
            <div class="grid gap-6 lg:grid-cols-[1fr_auto] lg:items-end">
                <h2 v-reveal class="max-w-xl heading">Што направивме досега, во негово име</h2>
                <Link
                    v-reveal="80"
                    :href="newsIndex.url()"
                    class="group inline-flex items-center gap-2 text-[15px] font-medium text-leaf transition-colors hover:text-primary"
                >
                    Сите акции
                    <ArrowRight class="size-4 transition-transform duration-300 group-hover:translate-x-0.5" />
                </Link>
            </div>

            <dl ref="numbers" class="mt-12 grid grid-cols-2 gap-x-6 gap-y-10 border-t border-ink/10 pt-10 lg:grid-cols-4">
                <div v-for="stat in stats" :key="stat.label" class="flex flex-col">
                    <dt class="order-2 mt-2 max-w-[14rem] leading-snug text-soft">{{ stat.label }}</dt>
                    <dd class="font-serif text-5xl font-medium tracking-[-0.02em] text-primary tabular-nums lg:text-6xl">
                        {{ Math.round(stat.value * shown) }}
                    </dd>
                </div>
            </dl>

            <div class="mt-14 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
                <figure v-for="(photo, index) in photos" :key="photo.src" v-reveal="index * 90" :class="index % 2 ? 'lg:mt-10' : ''">
                    <img
                        :src="photo.src"
                        :alt="photo.alt"
                        loading="lazy"
                        class="aspect-[4/5] w-full rounded-2xl object-cover"
                        :style="{ objectPosition: photo.position }"
                    />
                    <figcaption class="mt-3 text-sm leading-snug text-soft">{{ photo.caption }}</figcaption>
                </figure>
            </div>
        </AppContainer>
    </section>
</template>
