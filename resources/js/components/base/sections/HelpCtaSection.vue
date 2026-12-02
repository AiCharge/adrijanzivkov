<script setup lang="ts">
import { create as storyCreate } from '@/actions/App/Http/Controllers/StorySubmissionController';
import { Link } from '@inertiajs/vue3';
import { ArrowRight } from '@lucide/vue';
</script>

<template>
    <section class="px-3 sm:px-5">
        <div v-reveal class="mx-auto max-w-[88rem] rounded-[2rem] bg-[#04321d] px-6 py-16 text-white sm:px-8 lg:py-28">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="heading">Имаш потреба од помош?</h2>
                <p class="mt-5 text-lg leading-relaxed text-pretty text-white/70">
                    Доколку поминуваш низ тежок период, сподели ја својата приказна. Ќе направиме сè што е во наша моќ да помогнеме.
                </p>
                <Link
                    :href="storyCreate.url()"
                    class="group mt-8 inline-flex items-center gap-2 rounded-full bg-white px-6 py-3.5 text-[15px] font-medium text-primary transition hover:bg-mint active:scale-[.98]"
                >
                    Побарај помош
                    <ArrowRight class="size-4 transition-transform duration-300 group-hover:translate-x-0.5" />
                </Link>
            </div>
        </div>
    </section>
</template>
