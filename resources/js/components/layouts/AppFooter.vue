<script setup lang="ts">
import AboutController from '@/actions/App/Http/Controllers/AboutController';
import HomeController from '@/actions/App/Http/Controllers/HomeController';
import { privacy, terms } from '@/actions/App/Http/Controllers/LegalController';
import { create as competition } from '@/actions/App/Http/Controllers/CompetitionApplicationController';
import { index as newsIndex } from '@/actions/App/Http/Controllers/NewsController';
import { create as storyCreate } from '@/actions/App/Http/Controllers/StorySubmissionController';
import AppContainer from '@/components/base/containers/AppContainer.vue';
import LogoDark from '@/components/logos/LogoDark.vue';
import { Link } from '@inertiajs/vue3';

const navigationLinks = [
    { label: 'За Адријан', href: HomeController.url() + '#about-adrijan' },
    { label: 'Нашата мисија', href: HomeController.url() + '#our-mission' },
    { label: 'За фондацијата', href: AboutController.url() },
    { label: 'Новости', href: newsIndex.url() },
    { label: 'Сподели идеја, изгради бизнис', href: competition.url() },
    { label: 'Контакт', href: HomeController.url() + '#contact' },
];

const legalLinks = [
    { label: 'Услови на користење', href: terms.url() },
    { label: 'Политика за приватност', href: privacy.url() },
];
</script>

<template>
    <footer class="mt-20 border-t border-ink/10 lg:mt-28">
        <AppContainer class="grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-[1fr_auto_auto] lg:gap-24">
            <div class="sm:col-span-2 lg:col-span-1">
                <Link :href="HomeController.url()" class="block w-fit" aria-label="Почетна">
                    <LogoDark class="h-9 w-auto" />
                </Link>
                <p class="mt-5 max-w-xs leading-relaxed text-soft">Фондација посветена на помош, надеж и инспирација за луѓе кои имаат потреба.</p>
            </div>

            <nav class="flex flex-col gap-3 text-[15px]" aria-label="Навигација">
                <Link v-for="link in navigationLinks" :key="link.label" :href="link.href" class="w-fit text-soft transition-colors hover:text-ink">
                    {{ link.label }}
                </Link>
                <Link :href="storyCreate.url()" class="w-fit font-medium text-leaf transition-colors hover:text-primary">Побарај помош</Link>
            </nav>

            <nav class="flex flex-col gap-3 text-[15px]" aria-label="Правни информации">
                <Link v-for="link in legalLinks" :key="link.label" :href="link.href" class="w-fit text-soft transition-colors hover:text-ink">
                    {{ link.label }}
                </Link>
            </nav>
        </AppContainer>
        <AppContainer class="pb-8 text-sm text-soft">
            &copy; {{ new Date().getFullYear() }} Фондација „Адријан Живков“. Пријатели и семејство, во чест на Адријан.
        </AppContainer>
    </footer>
</template>
