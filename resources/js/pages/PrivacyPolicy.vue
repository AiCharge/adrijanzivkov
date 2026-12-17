<script setup lang="ts">
import AppContainer from '@/components/base/containers/AppContainer.vue';
import AppSection from '@/components/base/sections/AppSection.vue';
import PageHero from '@/components/base/sections/PageHero.vue';
import DefaultLayout from '@/layouts/DefaultLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: DefaultLayout,
});
</script>

<template>
    <Head title="Политика за приватност" />

    <PageHero title="Политика за приватност" description="Последно ажурирање: декември 2026" />

    <AppSection class="pt-10! md:pt-14!">
        <AppContainer>
            <div v-reveal class="max-w-3xl">
                <div
                    class="flex flex-col divide-y divide-ink/10 leading-relaxed text-soft [&_section]:py-8 [&_section:first-child]:pt-0 [&_section:last-child]:pb-0"
                >
                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">1. Вовед</h2>
                        <p class="leading-relaxed">
                            Здружението „Адријан Живков" (во натамошниот текст: „Здружението", „ние", „нас") ја почитува приватноста на сите
                            посетители на оваа веб-страница (во натамошниот текст: „Страницата"). Оваа Политика за приватност ја објаснува нашата
                            практика во однос на личните податоци.
                        </p>
                        <p class="mt-3 leading-relaxed">
                            Здружението го основаа пријатели и семејство на Адријан Живков, кои делуваат во негово име, без никаква добивка.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">2. Податоци кои ги собираме</h2>
                        <p class="leading-relaxed">
                            Здружението не собира лични податоци на посетителите автоматски. Не постои регистрација, најава или следење на
                            корисниците.
                        </p>
                        <p class="mt-3 leading-relaxed">Единствените содржини кои ги складираме на нашите сервери се:</p>
                        <ul class="mt-3 list-disc space-y-2 pl-6 leading-relaxed marker:text-primary">
                            <li><strong>Новости</strong>: приказни и вести поврзани со активностите на Здружението;</li>
                            <li><strong>Потреби за донации</strong>: огласи за лица кои имаат потреба од помош, објавени со нивна согласност;</li>
                            <li>
                                <strong>Поднесени приказни</strong>: доколку доброволно го пополните формуларот „Побарај помош", ги складираме вашето
                                име, телефонски број и пораката која сте ја напишале. Овие податоци се користат исклучиво за да ве контактираме и да
                                проценеме дали можеме да помогнеме. Не ги споделуваме со трети страни.
                            </li>
                            <li>
                                <strong>Пријави за натпреварот</strong>: доколку го пријавите тимот на „Сподели идеја, изгради бизнис", ги складираме
                                името на тимот, имињата на членовите, телефонскиот број, е-поштата и, ако ги внесете, училиштето и идејата. Ги
                                користиме само за организација на натпреварот и за сертификатите. Не ги споделуваме со трети страни.
                            </li>
                            <li>
                                <strong>Понуди за помош</strong>: доколку пополните форма за да помогнете на некој наш настан, ги складираме името или
                                фирмата, телефонскиот број и, ако ги внесете, лицето за контакт, е-поштата, што би сакале да покриете и пораката. Ги
                                користиме само за да Ве контактираме за таа помош. Не ги споделуваме со трети страни.
                            </li>
                        </ul>
                        <p class="mt-3 leading-relaxed">
                            На нашите настани фотографираме и снимаме, и тоа го најавуваме однапред. Фотографии на кои некој јасно се гледа ги
                            објавуваме на Страницата и на Instagram само со негова посебна согласност, а за помладите од 18 години согласноста ја дава
                            родител. Ако сепак не сакате да бидете на некоја фотографија, пишете ни и ќе ја отстраниме.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">3. Колачиња (Cookies)</h2>
                        <p class="leading-relaxed">
                            Страницата може да користи технички неопходни колачиња исклучиво за обезбедување на основното функционирање. Не користиме
                            колачиња за следење, аналитика или маркетинг. Никакви лични податоци не се собираат преку колачиња.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">4. Донации</h2>
                        <p class="leading-relaxed">
                            Преку Страницата не се плаќа ништо и не собираме никакви финансиски ни платежни податоци. Сметките наведени во нашите
                            објави се секогаш на лицето во потреба. Како се даваат и трошат донациите е опишано во Условите на користење.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">5. Надворешни врски</h2>
                        <p class="leading-relaxed">
                            Страницата може да содржи врски до надворешни веб-страници (на пример профили на социјални мрежи). Здружението не сноси
                            одговорност за политиките за приватност на тие страници и ве поттикнуваме сами да се запознаете со нив.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">6. Измени на Политиката</h2>
                        <p class="leading-relaxed">
                            Оваа Политика за приватност може да се ажурира периодично. Датумот на последното ажурирање е наведен на почетокот на
                            документот. Препорачуваме периодично да ја прегледувате.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">7. Контакт</h2>
                        <p class="leading-relaxed">За прашања поврзани со оваа Политика за приватност, контактирајте не на:</p>
                        <p class="mt-3 leading-relaxed">
                            <strong>Здружение „Адријан Живков"</strong><br />
                            <a
                                href="mailto:info@adrijanzivkov.org"
                                class="font-medium text-primary underline underline-offset-2 hover:text-primary-dark"
                            >
                                info@adrijanzivkov.org
                            </a>
                        </p>
                    </section>
                </div>
            </div>
        </AppContainer>
    </AppSection>
</template>
