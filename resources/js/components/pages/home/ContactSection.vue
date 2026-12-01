<script setup lang="ts">
import AppContainer from '@/components/base/containers/AppContainer.vue';
import { ArrowRight } from '@lucide/vue';

const contacts = [
    { label: 'Е-пошта', value: 'adrijanfoundation@gmail.com', href: 'mailto:adrijanfoundation@gmail.com', external: false },
    { label: 'Телефон', value: '+389 77720475', href: 'tel:+38977720475', external: false },
    { label: 'Инстаграм', value: '@adrijanzivkov', href: 'https://www.instagram.com/adrijanzivkov/', external: true },
];
</script>

<template>
    <section id="contact" class="bg-mist">
        <AppContainer class="grid gap-10 py-16 lg:grid-cols-2 lg:gap-24 lg:py-32">
            <div v-reveal>
                <h2 class="heading">Стапи во контакт со Фондацијата</h2>
                <p class="mt-5 max-w-md text-lg leading-relaxed text-soft">
                    Нашата мисија е да донесеме надеж и поддршка таму каде што најмногу недостига.
                </p>
            </div>

            <div v-reveal="100" class="divide-y divide-ink/10">
                <a
                    v-for="contact in contacts"
                    :key="contact.label"
                    :href="contact.href"
                    :target="contact.external ? '_blank' : undefined"
                    :rel="contact.external ? 'noopener' : undefined"
                    class="group flex items-center justify-between gap-6 py-5 first:pt-0"
                >
                    <span class="min-w-0">
                        <span class="block text-sm text-soft">{{ contact.label }}</span>
                        <span
                            class="mt-0.5 block text-lg font-medium tracking-[-0.02em] break-words transition-colors group-hover:text-leaf sm:text-xl"
                            >{{ contact.value }}</span
                        >
                    </span>
                    <ArrowRight class="size-5 shrink-0 text-faint transition duration-300 group-hover:translate-x-1 group-hover:text-leaf" />
                </a>
            </div>
        </AppContainer>
    </section>
</template>
