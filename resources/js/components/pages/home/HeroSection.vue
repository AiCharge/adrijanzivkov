<script setup lang="ts">
import HomeController from '@/actions/App/Http/Controllers/HomeController';
import { create as storyCreate } from '@/actions/App/Http/Controllers/StorySubmissionController';
import AppContainer from '@/components/base/containers/AppContainer.vue';
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
</script>

<template>
    <AppContainer class="grid items-center gap-14 pt-10 pb-8 md:pt-16 lg:grid-cols-[1.15fr_1fr] lg:gap-16 lg:pt-12">
        <div>
            <h1 class="max-w-[13ch] animate-rise heading-display">Да внесеме топлина <span class="text-faint">таму каде што е студено.</span></h1>

            <p class="mt-6 max-w-md animate-rise text-lg leading-relaxed text-pretty text-soft [animation-delay:150ms]">
                Нашата мисија е да донесеме <span class="font-medium text-ink">надеж и поддршка</span> таму каде што најмногу недостига, кај луѓе што
                се соочуваат со болест, неправда или тежок животен предизвик.
            </p>

            <div class="mt-8 flex animate-rise flex-wrap items-center gap-3 [animation-delay:250ms]">
                <Link
                    :href="HomeController.url() + '#donations'"
                    class="group inline-flex items-center gap-2 rounded-full bg-primary px-6 py-3.5 text-[15px] font-medium text-white transition hover:bg-primary-hover active:scale-[.98]"
                >
                    Помогни
                    <ArrowRight class="size-4 transition-transform duration-300 group-hover:translate-x-0.5" />
                </Link>
                <Link
                    :href="storyCreate.url()"
                    class="rounded-full px-6 py-3.5 text-[15px] font-medium ring-1 ring-ink/15 transition hover:ring-ink/40 active:scale-[.98]"
                >
                    Побарај помош
                </Link>
            </div>
        </div>

        <div class="relative mx-auto w-full max-w-md animate-rise [animation-delay:100ms] lg:max-w-none">
            <img
                src="/images/pages/about-adrijan/5.webp"
                alt="Адријан Живков се смее, седнат во парк"
                width="1066"
                height="1600"
                class="mx-auto w-full max-w-sm rounded-[2rem] lg:mr-0 lg:max-w-[24rem]"
            />
        </div>
    </AppContainer>
</template>
