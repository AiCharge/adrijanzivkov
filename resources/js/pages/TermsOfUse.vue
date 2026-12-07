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
    <Head title="Услови на користење" />

    <PageHero title="Услови на користење" description="Последно ажурирање: декември 2026" />

    <AppSection class="pt-10! md:pt-14!">
        <AppContainer>
            <div v-reveal class="max-w-3xl">
                <div
                    class="flex flex-col divide-y divide-ink/10 leading-relaxed text-soft [&_section]:py-8 [&_section:first-child]:pt-0 [&_section:last-child]:pb-0"
                >
                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">1. Општи одредби</h2>
                        <p class="leading-relaxed">
                            Добредојдовте на веб-страницата <strong>adrijanzivkov.org</strong> (во натамошниот текст: „Страницата"). Со пристапувањето
                            и користењето на оваа Страница, вие се согласувате со овие Услови на користење. Ве молиме прочитајте ги внимателно пред да
                            продолжите. Доколку не се согласувате со кој било дел од условите, ве молиме не ја користете Страницата.
                        </p>
                        <p class="mt-3 leading-relaxed">
                            Страницата ја водат пријатели и семејство на Адријан Живков, под името Фондација „Адријан Живков" (во натамошниот текст:
                            „Фондацијата"). Фондацијата не е регистрирана организација.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">2. Цел на Страницата</h2>
                        <p class="leading-relaxed">
                            Страницата служи како платформа преку која Фондацијата ги презентира своите активности, споделува приказни на луѓе кои се
                            соочуваат со тешкотии и овозможува видливост за лицата кои имаат потреба од помош. Целта на Фондацијата е да инспирира
                            солидарност и да поттикне општествена одговорност.
                        </p>
                        <p class="mt-3 leading-relaxed">
                            Страницата содржи и формулар преку кој лицата во потреба можат доброволно да ги споделат своите околности и да побараат
                            помош. Поднесувањето на формуларот подразбира давање согласност за употреба на контакт информациите (име и телефон)
                            исклучиво за целите на Фондацијата.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">3. Автентичност на приказните</h2>
                        <p class="leading-relaxed">
                            Фондацијата вложува напори за проверка на идентитетот и ситуацијата на лицата чии приказни се објавуваат на Страницата.
                            Сепак,
                            <strong
                                >Фондацијата не гарантира целосна веродостојност, точност или комплетност на информациите содржани во публикуваните
                                приказни</strong
                            >. Споделените содржини се базираат на информации добиени од самите засегнати лица или нивни блиски.
                        </p>
                        <p class="mt-3 leading-relaxed">
                            Корисниците кои одлучуваат да донираат го прават тоа на своја одговорност и дискреција. Фондацијата не сноси правна
                            одговорност за евентуални неточности, лажни наводи или злоупотреби од страна на трети лица.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">4. Донации</h2>
                        <p class="leading-relaxed">Преку Страницата не се плаќа ништо. Може да се помогне на два начина:</p>
                        <ul class="mt-3 list-disc space-y-2 pl-6 leading-relaxed marker:text-primary">
                            <li>
                                <strong>Директно на лицето во потреба.</strong> Кога објавуваме потреба на конкретно лице, сметката наведена во
                                објавата е секогаш на тоа лице, па парите одат директно кај него.
                            </li>
                            <li>
                                <strong>Преку нашите акции.</strong> Акциите најчесто ги помагаат семејството, пријателите и луѓе што го познаваа
                                Адријан. Со нивните донации се купуваат работите што ги носиме кај луѓето во потреба.
                            </li>
                        </ul>
                        <p class="mt-3 leading-relaxed">
                            Никој од нас нема никаква корист. Ако сакате да дознаете повеќе за некоја акција, пишете ни.
                        </p>
                        <p class="mt-3 leading-relaxed">
                            Донаторите се повикуваат на сопствена претпазливост и дискреција при одлучувањето за донирање. Кога донирате директно на
                            лице во потреба, Фондацијата не дава гаранции за употребата на средствата откако ќе стигнат до примателот.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">5. Интелектуална сопственост</h2>
                        <p class="leading-relaxed">
                            Сите содржини на Страницата, вклучувајќи текст, фотографии, логоа, графики и дизајн, се сопственост на Фондацијата или се
                            користат со дозвола на нивните сопственици. Забранета е нивна употреба, репродукција, дистрибуција или модификација без
                            претходна писмена согласност на Фондацијата, освен ако поинаку не е наведено.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">6. Ограничување на одговорноста</h2>
                        <p class="leading-relaxed">
                            Страницата се обезбедува „таква каква што е", без гаранции за непрекинат пристап или отсуство на грешки. Фондацијата не
                            сноси одговорност за:
                        </p>
                        <ul class="mt-3 list-disc space-y-2 pl-6 leading-relaxed marker:text-primary">
                            <li>загуби настанати поради донации базирани на неверификувани информации;</li>
                            <li>технички проблеми, прекини во работата на Страницата или губење на податоци;</li>
                            <li>содржини на надворешни веб-страници до кои Страницата може да упатува;</li>
                            <li>штети од каква и да е природа кои произлегуваат од употребата на Страницата.</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">7. Однесување на корисниците</h2>
                        <p class="leading-relaxed">Со користењето на Страницата, корисниците се обврзуваат дека нема да:</p>
                        <ul class="mt-3 list-disc space-y-2 pl-6 leading-relaxed marker:text-primary">
                            <li>шират лажни, навредливи или злонамерни информации;</li>
                            <li>се обидуваат да го нарушат функционирањето на Страницата;</li>
                            <li>ги злоупотребуваат личните податоци на трети лица објавени на Страницата;</li>
                            <li>вршат активности спротивни на законите на Република Северна Македонија.</li>
                        </ul>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">8. Измени на условите</h2>
                        <p class="leading-relaxed">
                            Фондацијата го задржува правото да ги измени овие Услови на користење во секое време. Измените стапуваат на сила со
                            нивното објавување на Страницата. Продолженото користење на Страницата по објавувањето на измените се смета за прифаќање
                            на новите услови.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">9. Применливо право</h2>
                        <p class="leading-relaxed">
                            Овие Услови на користење се уредуваат и толкуваат во согласност со законодавството на Република Северна Македонија. За
                            сите спорови кои произлегуваат од или се поврзани со употребата на Страницата, надлежен е судот во Скопје.
                        </p>
                    </section>

                    <section>
                        <h2 class="mb-4 text-xl font-semibold tracking-[-0.025em] text-ink md:text-2xl">10. Контакт</h2>
                        <p class="leading-relaxed">
                            За прашања поврзани со овие Услови на користење, можете да не контактирате на:
                            <a
                                href="mailto:adrijanfoundation@gmail.com"
                                class="font-medium text-primary underline underline-offset-2 hover:text-primary-dark"
                            >
                                adrijanfoundation@gmail.com
                            </a>
                        </p>
                    </section>
                </div>
            </div>
        </AppContainer>
    </AppSection>
</template>
