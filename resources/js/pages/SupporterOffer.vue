<script setup lang="ts">
import { create as competition } from '@/actions/App/Http/Controllers/CompetitionApplicationController';
import { privacy, terms } from '@/actions/App/Http/Controllers/LegalController';
import { store } from '@/actions/App/Http/Controllers/SupporterOfferController';
import SupporterPresentationController from '@/actions/App/Http/Controllers/SupporterPresentationController';
import CompetitionMark from '@/components/pages/competition/CompetitionMark.vue';
import type { SupporterOfferInterestOptionInterface } from '@/interfaces/supporter-offer-interface';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import '../../css/fonts.css';

/**
 * Where a company or a person says what they would like to cover. It is only an offer to talk:
 * no money is asked for here. Prizes are donated to the association under a written agreement,
 * and everything else is paid to the suppliers directly.
 */
defineProps<{ interests: SupporterOfferInterestOptionInterface[] }>();

const steps = [
    { number: '01', title: 'Пополнете ја формата', text: 'Кажете ни што би сакале да покриете. Ова не е обврска.' },
    { number: '02', title: 'Ќе Ве контактираме', text: 'Заедно ги договараме деталите. За наградите потпишуваме договор за донација.' },
    {
        number: '03',
        title: 'Секој денар е видлив',
        text: 'Наградите ги донирате на сметката на Здружението, кое ги исплаќа на победниците. Сè друго го плаќате директно на фирмата, со фактура на Ваше име.',
    },
];

const gives = [
    'Вашето лого на adrijanzivkov.org/natprevar',
    'Името или логото на големиот чек за наградата',
    'Спомнување на сцена, пред младите и гостите',
    'Во нашите објави и соопштението за медиумите',
    'Врамена благодарница',
    'Детален извештај со фотографии',
];

const presentationUrl = SupporterPresentationController.url();

const root = ref<HTMLElement | null>(null);
const thankedName = ref<string | null>(null);

const form = useForm({
    name: '',
    contact_person: '',
    phone: '',
    email: '',
    interests: [] as string[],
    message: '',
    agreed: false,
});

const errors = computed(() => form.errors as Record<string, string | undefined>);

/** The server reports a wrong option against its position, such as interests.0, so any of them shows under the options. */
const interestsError = computed(() => Object.entries(errors.value).find(([field]) => field.startsWith('interests'))?.[1]);

/**
 * A checkbox clears its error on change, once Vue has stored the tick: clearing on its earlier input event
 * re-renders the box from the old value and undoes the click.
 */
function clearFieldError(event: Event): void {
    const target = event.target as HTMLInputElement;

    if (target.type === 'checkbox' && event.type !== 'change') {
        return;
    }

    const fields = Object.keys(form.errors).filter((field) => field === target.name || field.startsWith(`${target.name}.`));

    if (fields.length > 0) {
        form.clearErrors(...(fields as never[]));
    }
}

function submit(): void {
    form.post(store.url(), {
        preserveScroll: true,
        onSuccess: async () => {
            thankedName.value = form.name.trim();
            form.reset();
            await nextTick();
            root.value?.scrollIntoView({ block: 'start' });
        },
        onError: async () => {
            await nextTick();
            root.value?.querySelector<HTMLElement>('[aria-invalid="true"]')?.focus();
        },
    });
}

onMounted(() => (document.documentElement.style.backgroundColor = '#03190e'));
onBeforeUnmount(() => (document.documentElement.style.backgroundColor = ''));

const inputClass =
    'w-full rounded-2xl bg-white/[.05] px-4 py-3.5 text-base text-white ring-1 ring-white/12 outline-none transition duration-200 placeholder:text-white/35 hover:ring-white/25 focus:bg-white/[.08] focus:ring-2 focus:ring-[#bef264] aria-invalid:ring-2 aria-invalid:ring-[#ff8a80]';
</script>

<template>
    <div class="supporter stage min-h-svh overflow-x-clip bg-[#03190e] text-base text-white selection:bg-[#bef264] selection:text-[#04140b]">
        <Head title="Стани поддржувач" />

        <nav class="absolute inset-x-0 top-0 z-40">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-5 sm:px-8">
                <Link :href="competition.url()" class="flex items-center gap-2.5 text-sm font-medium tracking-tight">
                    <CompetitionMark class="size-7 text-[#bef264]" />
                    Здружение „Адријан Живков“
                </Link>
                <Link :href="competition.url()" class="text-sm text-white/65 hover:text-white">
                    <span aria-hidden="true">←</span> За натпреварот
                </Link>
            </div>
        </nav>

        <header class="relative isolate overflow-hidden">
            <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
                <span class="floor"></span>
            </div>
            <div class="mx-auto max-w-7xl px-5 pt-32 pb-16 sm:px-8 lg:pt-40 lg:pb-24">
                <p class="rise mono text-[11px] text-white/50 sm:text-xs" style="--delay: 0ms">
                    <span class="text-[#bef264]">Сподели идеја, изгради бизнис</span> &middot; 22.12 &middot; Амор, Кочани
                </p>
                <h1
                    class="rise mt-5 font-[Montserrat] text-[clamp(2.5rem,6vw,5rem)] leading-[0.95] tracking-[-0.035em] uppercase"
                    style="--delay: 80ms"
                >
                    <span class="block font-light">Стани</span>
                    <span class="block font-black text-[#bef264]">поддржувач.</span>
                </h1>
                <p class="rise mt-8 max-w-2xl text-lg leading-relaxed text-white/70 sm:text-xl" style="--delay: 200ms">
                    Поддржете го натпреварот за идеи на младите и новогодишните пакетчиња за децата во Кочани, во чест на Адријан Живков.
                    <span class="text-white">Наградите ги донирате на Здружението со писмен договор, а сè друго го плаќате директно на фирмата.</span>
                </p>
                <p class="rise mt-4 max-w-2xl leading-relaxed text-white/50" style="--delay: 260ms">
                    Досега ова најчесто го правевме сами, со донации од семејството, пријателите и луѓе што го познаваа Адријан. Сами не можеме да го
                    направиме доволно големо: колку повеќе луѓе се приклучат, толку поголемо ќе биде, и толку побрзо Кочани ќе се крене по сè што
                    помина.
                </p>

                <ol class="mt-14 grid gap-4 md:grid-cols-3">
                    <li
                        v-for="(step, index) in steps"
                        :key="step.number"
                        class="rise hud rounded-3xl bg-white/[.02] p-6 sm:p-7"
                        :style="{ '--delay': `${320 + index * 90}ms` }"
                    >
                        <p class="mono text-[11px] text-[#bef264]">{{ step.number }}</p>
                        <h2 class="mt-3 font-[Montserrat] text-xl font-black tracking-[-0.01em] uppercase">{{ step.title }}</h2>
                        <p class="mt-2 leading-relaxed text-white/65">{{ step.text }}</p>
                    </li>
                </ol>
            </div>
        </header>

        <section ref="root" class="mx-auto max-w-7xl scroll-mt-4 px-5 pb-24 sm:px-8 lg:pb-32">
            <div v-if="thankedName !== null" class="max-w-2xl" role="status">
                <h2 class="font-[Montserrat] text-[clamp(2rem,4.4vw,3.25rem)] leading-[1.04] font-light tracking-[-0.03em] uppercase">
                    Ви благодариме<template v-if="thankedName"
                        >, <span class="font-black text-[#bef264]">{{ thankedName }}.</span></template
                    >
                    <span v-else class="font-black text-[#bef264]">.</span>
                </h2>
                <p class="mt-6 text-lg leading-relaxed text-white/70">
                    Ќе Ве контактираме на телефонот што го оставивте за да ги договориме деталите. Наградите се донираат на сметката на Здружението со
                    писмен договор, а сè друго се плаќа директно на фирмите.
                </p>
                <Link
                    :href="competition.url()"
                    class="mt-9 inline-flex rounded-full bg-[#bef264] px-7 py-3.5 text-base font-bold text-[#04140b] transition duration-300 hover:-translate-y-0.5 hover:bg-[#d9f99d]"
                >
                    Погледнете го натпреварот →
                </Link>
            </div>

            <div v-else class="grid gap-12 lg:grid-cols-[1fr_24rem] lg:gap-16">
                <form
                    class="rounded-[2rem] bg-[#062a18]/80 p-6 shadow-[0_40px_120px_-40px_rgba(190,242,100,.3)] ring-1 ring-white/10 backdrop-blur-sm sm:p-10"
                    novalidate
                    @submit.prevent="submit"
                    @input="clearFieldError"
                    @change="clearFieldError"
                >
                    <h2 class="font-[Montserrat] text-[clamp(1.6rem,3vw,2.3rem)] leading-[1.08] font-black tracking-[-0.02em] uppercase">
                        Што би сакале да покриете?
                    </h2>
                    <p class="mt-3 text-white/60">Изберете едно или повеќе, или ништо ако сакате прво да разговараме.</p>

                    <fieldset class="mt-7">
                        <legend class="sr-only">Што би сакале да покриете</legend>
                        <div class="grid gap-3 sm:grid-cols-2">
                            <label
                                v-for="interest in interests"
                                :key="interest.value"
                                class="flex cursor-pointer items-start gap-3 rounded-2xl bg-white/[.04] px-4 py-3.5 ring-1 ring-white/10 transition hover:ring-white/25 has-checked:bg-[#bef264]/[.08] has-checked:ring-[#bef264]/60"
                            >
                                <input
                                    v-model="form.interests"
                                    name="interests"
                                    type="checkbox"
                                    :value="interest.value"
                                    class="mt-0.5 size-5 shrink-0 accent-[#bef264]"
                                    :aria-invalid="!!interestsError"
                                />
                                <span class="leading-snug text-white/85">{{ interest.label }}</span>
                            </label>
                        </div>
                        <p v-if="interestsError" class="mt-2 text-sm text-[#ff8a80]">{{ interestsError }}</p>
                    </fieldset>

                    <div class="mt-9 grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="name" class="mb-1.5 block text-sm font-medium text-white/75">Фирма или Ваше име</label>
                            <input
                                id="name"
                                v-model="form.name"
                                name="name"
                                type="text"
                                autocomplete="organization"
                                maxlength="150"
                                :aria-invalid="!!errors.name"
                                :class="inputClass"
                            />
                            <p v-if="errors.name" class="mt-2 text-sm text-[#ff8a80]">{{ errors.name }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="contact_person" class="mb-1.5 block text-sm font-medium text-white/75">Лице за контакт, ако сте фирма</label>
                            <input
                                id="contact_person"
                                v-model="form.contact_person"
                                name="contact_person"
                                type="text"
                                autocomplete="name"
                                maxlength="100"
                                :aria-invalid="!!errors.contact_person"
                                :class="inputClass"
                            />
                            <p v-if="errors.contact_person" class="mt-2 text-sm text-[#ff8a80]">{{ errors.contact_person }}</p>
                        </div>
                        <div>
                            <label for="phone" class="mb-1.5 block text-sm font-medium text-white/75">Телефон</label>
                            <input
                                id="phone"
                                v-model="form.phone"
                                name="phone"
                                type="tel"
                                inputmode="tel"
                                autocomplete="tel"
                                maxlength="50"
                                placeholder="070 000 000"
                                :aria-invalid="!!errors.phone"
                                :class="inputClass"
                            />
                            <p v-if="errors.phone" class="mt-2 text-sm text-[#ff8a80]">{{ errors.phone }}</p>
                        </div>
                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-white/75">Е-пошта, ако сакате</label>
                            <input
                                id="email"
                                v-model="form.email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                maxlength="255"
                                :aria-invalid="!!errors.email"
                                :class="inputClass"
                            />
                            <p v-if="errors.email" class="mt-2 text-sm text-[#ff8a80]">{{ errors.email }}</p>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="message" class="mb-1.5 block text-sm font-medium text-white/75">Порака, ако сакате</label>
                            <textarea
                                id="message"
                                v-model="form.message"
                                name="message"
                                rows="4"
                                maxlength="2000"
                                placeholder="На пример: 100 пакетчиња, или печатење на плакатите."
                                :aria-invalid="!!errors.message"
                                :class="[inputClass, 'resize-none leading-relaxed']"
                            ></textarea>
                            <p v-if="errors.message" class="mt-2 text-sm text-[#ff8a80]">{{ errors.message }}</p>
                        </div>
                    </div>

                    <div class="mt-8">
                        <label class="flex cursor-pointer items-start gap-4">
                            <input
                                v-model="form.agreed"
                                name="agreed"
                                type="checkbox"
                                class="mt-1 size-5 shrink-0 accent-[#bef264]"
                                :aria-invalid="!!errors.agreed"
                            />
                            <span class="leading-relaxed text-white/75">
                                Се согласувам со
                                <a :href="terms.url()" target="_blank" class="text-[#bef264] underline underline-offset-4">Условите на користење</a>
                                и
                                <a :href="privacy.url()" target="_blank" class="text-[#bef264] underline underline-offset-4"
                                    >Политиката за приватност</a
                                >.
                            </span>
                        </label>
                        <p v-if="errors.agreed" class="mt-2 text-sm text-[#ff8a80]">{{ errors.agreed }}</p>
                    </div>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="mt-10 cursor-pointer rounded-full bg-[#bef264] px-8 py-3.5 text-base font-bold text-[#04140b] shadow-[0_18px_50px_-18px_rgba(190,242,100,.6)] transition duration-300 hover:-translate-y-0.5 hover:bg-[#d9f99d] active:scale-95 disabled:cursor-wait disabled:opacity-60"
                    >
                        {{ form.processing ? 'Се испраќа…' : 'Испрати →' }}
                    </button>
                </form>

                <aside class="space-y-5 self-start lg:sticky lg:top-8">
                    <div class="rounded-3xl bg-[#062a18] p-6 ring-1 ring-white/10 sm:p-7">
                        <h2 class="font-[Montserrat] text-xl font-black text-[#bef264] uppercase">Што добивате Вие</h2>
                        <ul class="mt-4 space-y-3">
                            <li v-for="give in gives" :key="give" class="flex gap-3 leading-snug text-white/85">
                                <span
                                    class="mt-px grid size-5.5 shrink-0 place-items-center rounded-full bg-[#bef264] font-[Montserrat] text-xs font-black text-[#0a1f14]"
                                    aria-hidden="true"
                                    >✓</span
                                >
                                {{ give }}
                            </li>
                        </ul>
                        <p class="mt-5 text-sm leading-relaxed text-white/55">
                            Колку побрзо, толку подобро: пакетчињата ги пакуваме од 19 до 21 декември.
                        </p>
                    </div>
                    <a
                        :href="presentationUrl"
                        target="_blank"
                        rel="noopener"
                        class="flex items-center justify-between gap-4 rounded-3xl bg-white/[.04] px-6 py-5 ring-1 ring-white/10 transition hover:-translate-y-0.5 hover:ring-[#bef264]/50"
                    >
                        <span>
                            <span class="block font-bold">Презентацијата</span>
                            <span class="block text-sm text-white/55">Сите можности, во PDF</span>
                        </span>
                        <span class="text-[#bef264]" aria-hidden="true">→</span>
                    </a>
                    <p class="px-2 text-sm leading-relaxed text-white/50">
                        Здружението ги исплаќа наградите до последниот денар и никој од нас нема корист од ова.
                    </p>
                </aside>
            </div>
        </section>

        <footer class="border-t border-white/10">
            <div class="mx-auto flex max-w-7xl flex-col gap-4 px-5 py-8 text-sm text-white/55 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                <p>
                    Имате прашање?
                    <a href="tel:+38977720475" class="font-medium text-white hover:text-[#bef264]">+389 77 720 475</a>
                </p>
                <Link href="/" class="hover:text-white">adrijanzivkov.org</Link>
            </div>
        </footer>
    </div>
</template>

<style scoped>
.supporter {
    font-family: 'Inter Variable', sans-serif;
    font-optical-sizing: auto;
    letter-spacing: -0.011em;
}

/** The same dark green stage with a faint grid as the competition page. */
.stage {
    background-image:
        linear-gradient(rgba(190, 242, 100, 0.035) 1px, transparent 1px), linear-gradient(90deg, rgba(190, 242, 100, 0.035) 1px, transparent 1px);
    background-size: 64px 64px;
}

.mono {
    font-family: ui-monospace, 'SF Mono', Menlo, Consolas, 'Roboto Mono', monospace;
    letter-spacing: 0.16em;
    text-transform: uppercase;
}

/** Corner brackets around a panel, like a camera viewfinder. */
.hud {
    --corner: rgba(190, 242, 100, 0.75);
    background-image:
        linear-gradient(var(--corner), var(--corner)), linear-gradient(var(--corner), var(--corner)), linear-gradient(var(--corner), var(--corner)),
        linear-gradient(var(--corner), var(--corner)), linear-gradient(var(--corner), var(--corner)), linear-gradient(var(--corner), var(--corner)),
        linear-gradient(var(--corner), var(--corner)), linear-gradient(var(--corner), var(--corner));
    background-size:
        18px 2px,
        2px 18px,
        18px 2px,
        2px 18px,
        18px 2px,
        2px 18px,
        18px 2px,
        2px 18px;
    background-position:
        top left,
        top left,
        top right,
        top right,
        bottom left,
        bottom left,
        bottom right,
        bottom right;
    background-repeat: no-repeat;
    box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.07);
}

.floor {
    position: absolute;
    inset: auto -10% -14rem;
    height: 30rem;
    border-radius: 50%;
    background: radial-gradient(closest-side, rgba(190, 242, 100, 0.12), transparent 70%);
}

@media (prefers-reduced-motion: no-preference) {
    .rise {
        animation: supporter-rise 0.9s cubic-bezier(0.22, 1, 0.36, 1) var(--delay) both;
    }
}

@keyframes supporter-rise {
    from {
        opacity: 0;
        transform: translateY(14px);
    }
}
</style>
