<script setup lang="ts">
import HomeController from '@/actions/App/Http/Controllers/HomeController';
import { create as storyCreate } from '@/actions/App/Http/Controllers/StorySubmissionController';
import AppContainer from '@/components/base/containers/AppContainer.vue';
import FocusWords from '@/components/base/effects/FocusWords.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
</script>

<template>
    <AppContainer class="grid items-center gap-14 pt-10 pb-8 md:pt-16 lg:grid-cols-[1.15fr_1fr] lg:gap-16 lg:pt-12">
        <div>
            <h1 class="max-w-[13ch] heading-display"><FocusWords text="Да внесеме топлина" muted="таму каде што е студено." /></h1>

            <p class="mt-6 max-w-md animate-rise text-lg leading-relaxed text-pretty text-soft [animation-delay:550ms]">
                Нашата мисија е да донесеме <span class="font-medium text-ink">надеж и поддршка</span> таму каде што најмногу недостига, кај луѓе што
                се соочуваат со болест, неправда или тежок животен предизвик.
            </p>

            <div class="mt-8 flex animate-rise flex-wrap items-center gap-3 [animation-delay:700ms]">
                <Link
                    :href="HomeController.url() + '#donations'"
                    class="group inline-flex items-center gap-2 rounded-xl bg-primary px-6 py-3.5 text-[15px] font-medium text-white transition hover:bg-primary-hover active:scale-[.98]"
                >
                    Донирај
                    <ArrowRight class="size-4 transition-transform duration-300 group-hover:translate-x-0.5" />
                </Link>
                <Link
                    :href="storyCreate.url()"
                    class="rounded-xl px-6 py-3.5 text-[15px] font-medium ring-1 ring-ink/15 transition hover:ring-ink/40 active:scale-[.98]"
                >
                    Побарај помош
                </Link>
            </div>
        </div>

        <div class="relative mx-auto w-full max-w-md animate-rise [animation-delay:250ms] lg:max-w-none">
            <img
                src="/images/pages/about-adrijan/5.webp"
                alt="Адријан Живков се смее, седнат во парк"
                width="1066"
                height="1600"
                class="ml-auto w-[78%] rounded-3xl"
            />
            <figure class="absolute bottom-8 left-0 w-[44%] rounded-2xl bg-white p-2 shadow-[0_20px_50px_-20px_rgba(10,31,20,.35)]">
                <img
                    src="/images/pages/home/actions/presents.jpg"
                    alt="Новогодишни пакетчиња под елка"
                    width="825"
                    height="1100"
                    class="aspect-square w-full rounded-xl object-cover object-[50%_80%]"
                />
                <figcaption class="px-1.5 pt-2 pb-1 text-xs leading-snug text-soft">500 пакетчиња за неговиот роденден</figcaption>
            </figure>
        </div>
    </AppContainer>
</template>
