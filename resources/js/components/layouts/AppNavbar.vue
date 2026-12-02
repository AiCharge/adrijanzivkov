<script setup lang="ts">
import AboutController from '@/actions/App/Http/Controllers/AboutController';
import { create as competition } from '@/actions/App/Http/Controllers/CompetitionApplicationController';
import { index as donationNeedsIndex } from '@/actions/App/Http/Controllers/DonationNeedController';
import HomeController from '@/actions/App/Http/Controllers/HomeController';
import { index as newsIndex } from '@/actions/App/Http/Controllers/NewsController';
import { create as storyCreate } from '@/actions/App/Http/Controllers/StorySubmissionController';
import AppContainer from '@/components/base/containers/AppContainer.vue';
import LogoDark from '@/components/logos/LogoDark.vue';
import { Link } from '@inertiajs/vue3';
import { useWindowScroll } from '@vueuse/core';
import { X } from '@lucide/vue';
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';

const links = [
    { label: 'За фондацијата', href: AboutController.url() },
    { label: 'Нашата мисија', href: HomeController.url() + '#our-mission' },
    { label: 'Новости', href: newsIndex.url() },
    { label: 'Донации', href: donationNeedsIndex.url() },
    { label: 'Натпревар', href: competition.url() },
    { label: 'Контакт', href: HomeController.url() + '#contact' },
];

const isMenuOpen = ref(false);
const { y } = useWindowScroll();
const isRaised = computed(() => y.value > 16);

/** The drawer follows the finger while it is swiped to the right, and closes once it has moved far enough. */
const drag = ref(0);
let startX: number | null = null;

function onTouchStart(event: TouchEvent): void {
    startX = event.touches[0].clientX;
}

function onTouchMove(event: TouchEvent): void {
    if (startX !== null) {
        drag.value = Math.max(0, event.touches[0].clientX - startX);
    }
}

function onTouchEnd(): void {
    if (drag.value > 80) {
        isMenuOpen.value = false;
    }

    startX = null;
    drag.value = 0;
}

watch(isMenuOpen, (open) => {
    document.documentElement.style.overflow = open ? 'hidden' : '';

    if (open) {
        nextTick(() => document.querySelector<HTMLElement>('#site-menu')?.focus());
    }
});

onBeforeUnmount(() => (document.documentElement.style.overflow = ''));
</script>

<template>
    <nav
        class="sticky top-0 z-40 transition duration-300"
        :class="isRaised ? 'bg-white/85 shadow-[0_1px_0_rgba(10,31,20,.08)] backdrop-blur-lg' : 'bg-white'"
    >
        <AppContainer class="flex h-[4.5rem] items-center justify-between gap-6">
            <Link :href="HomeController.url()" class="shrink-0" aria-label="Почетна" @click="isMenuOpen = false">
                <LogoDark class="h-9 w-auto" />
            </Link>

            <div class="hidden items-center gap-7 lg:flex">
                <Link
                    v-for="link in links"
                    :key="link.label"
                    :href="link.href"
                    class="text-[15px] whitespace-nowrap text-soft transition-colors duration-200 hover:text-ink"
                >
                    {{ link.label }}
                </Link>
            </div>

            <div class="hidden shrink-0 items-center gap-5 lg:flex">
                <Link :href="storyCreate.url()" class="text-[15px] font-medium whitespace-nowrap transition-colors duration-200 hover:text-leaf">
                    Побарај помош
                </Link>
                <Link
                    :href="HomeController.url() + '#donations'"
                    class="rounded-full bg-primary px-4 py-2.5 text-[15px] font-medium whitespace-nowrap text-white transition hover:bg-primary-hover active:scale-[.98]"
                >
                    Донирај
                </Link>
            </div>

            <button
                type="button"
                class="-mr-2 grid size-11 cursor-pointer place-items-center lg:hidden"
                :aria-expanded="isMenuOpen"
                aria-controls="site-menu"
                aria-label="Отвори мени"
                @click="isMenuOpen = true"
            >
                <span class="flex w-5 flex-col items-end gap-1.5" aria-hidden="true">
                    <span class="h-0.5 w-5 rounded-full bg-ink"></span>
                    <span class="h-0.5 w-3.5 rounded-full bg-ink"></span>
                </span>
            </button>
        </AppContainer>

        <Teleport to="body">
            <Transition
                enter-active-class="transition duration-300"
                enter-from-class="opacity-0"
                leave-active-class="transition duration-250"
                leave-to-class="opacity-0"
            >
                <div
                    v-if="isMenuOpen"
                    class="fixed inset-0 z-50 bg-ink/35 backdrop-blur-[2px] lg:hidden"
                    aria-hidden="true"
                    @click="isMenuOpen = false"
                ></div>
            </Transition>
            <Transition
                enter-active-class="transition duration-400 ease-(--ease-soft) motion-reduce:transition-none"
                enter-from-class="translate-x-full"
                leave-active-class="transition duration-250 ease-in motion-reduce:transition-none"
                leave-to-class="translate-x-full"
            >
                <div
                    v-if="isMenuOpen"
                    id="site-menu"
                    role="dialog"
                    aria-modal="true"
                    aria-label="Мени"
                    tabindex="-1"
                    class="fixed inset-y-0 right-0 z-50 flex w-[min(22rem,86vw)] touch-pan-y flex-col overflow-y-auto overscroll-contain bg-white px-6 pt-[calc(env(safe-area-inset-top)+1rem)] pb-[calc(env(safe-area-inset-bottom)+1.5rem)] shadow-[-20px_0_60px_-20px_rgba(10,31,20,.35)] outline-none lg:hidden"
                    :class="{ 'transition-none!': drag > 0 }"
                    :style="drag > 0 ? { transform: `translateX(${drag}px)` } : undefined"
                    @keydown.esc="isMenuOpen = false"
                    @touchstart.passive="onTouchStart"
                    @touchmove.passive="onTouchMove"
                    @touchend="onTouchEnd"
                    @touchcancel="onTouchEnd"
                >
                    <div class="flex items-center justify-between">
                        <LogoDark class="h-8 w-auto" />
                        <button
                            type="button"
                            class="-mr-2 grid size-11 cursor-pointer place-items-center"
                            aria-label="Затвори мени"
                            @click="isMenuOpen = false"
                        >
                            <X class="size-5" />
                        </button>
                    </div>

                    <nav class="mt-8 flex flex-col">
                        <Link
                            v-for="(link, index) in links"
                            :key="link.label"
                            :href="link.href"
                            class="menu-link border-b border-ink/8 py-4 text-2xl font-medium tracking-[-0.03em]"
                            :style="{ animationDelay: `${120 + index * 50}ms` }"
                            @click="isMenuOpen = false"
                        >
                            {{ link.label }}
                        </Link>
                    </nav>

                    <div class="mt-auto grid gap-3 pt-8 text-center text-[15px] font-medium">
                        <Link
                            :href="HomeController.url() + '#donations'"
                            class="rounded-full bg-primary py-3.5 text-white"
                            @click="isMenuOpen = false"
                            >Донирај</Link
                        >
                        <Link :href="storyCreate.url()" class="rounded-full py-3.5 ring-1 ring-ink/15" @click="isMenuOpen = false"
                            >Побарај помош</Link
                        >
                    </div>
                </div>
            </Transition>
        </Teleport>
    </nav>
</template>

<style scoped>
@media (prefers-reduced-motion: no-preference) {
    .menu-link {
        animation: menu-link 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
}

@keyframes menu-link {
    from {
        opacity: 0;
        transform: translateX(24px);
    }
}
</style>
