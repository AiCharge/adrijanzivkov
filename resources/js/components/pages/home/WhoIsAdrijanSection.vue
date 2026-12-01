<script setup lang="ts">
import AppContainer from '@/components/base/containers/AppContainer.vue';
import WordReveal from '@/components/base/effects/WordReveal.vue';
import AppSection from '@/components/base/sections/AppSection.vue';
</script>

<template>
    <AppSection id="about-adrijan" class="bg-mist">
        <AppContainer>
            <WordReveal
                class="max-w-4xl text-[clamp(1.5rem,4vw,2.75rem)] leading-[1.2] font-semibold tracking-[-0.035em] text-balance"
                text='„Во тие кобни моменти, Адријан *херојски* *и* *без* *двоумење* го жртвуваше сопствениот живот, обидувајќи се *да* *спаси* што е можно поголем број луѓе."'
            />

            <div class="mt-20 grid items-center gap-12 lg:mt-32 lg:grid-cols-[24rem_1fr] lg:gap-24">
                <div v-reveal>
                    <img
                        src="/images/pages/home/who-is-adrijan-section/adrijan-mobile.webp"
                        alt="Адријан Живков"
                        loading="lazy"
                        width="762"
                        height="954"
                        class="w-full max-w-sm"
                    />
                </div>

                <div>
                    <h2 v-reveal class="heading">Кој е Адријан Живков?</h2>
                    <div v-reveal="100" class="mt-7 flex max-w-xl flex-col gap-5 text-lg leading-relaxed text-soft">
                        <p>
                            Адријан Живков е еден од трагично загинатите во пожарот во дискотеката „Пулс" во Кочани на 16 март 2025 година, во
                            најголемата трагедија што ја погоди Македонија, во која животот го загубија 63 лица.
                        </p>
                        <p>
                            Во чест на неговата <span class="font-medium text-ink">храброст, човечност и пожртвуваност</span>, ја основавме
                            Фондацијата „Адријан Живков". Нашата мисија е да пружиме поддршка и помош од секаков вид на сите оние на кои им е
                            потребна, водејќи се од вредностите што Адријан ги живееше и ги остави:
                            <span class="font-medium text-ink">солидарност, емпатија и несебичност.</span>
                        </p>
                    </div>
                </div>
            </div>
        </AppContainer>
    </AppSection>
</template>
