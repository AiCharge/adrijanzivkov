<script setup lang="ts">
import { store } from '@/actions/App/Http/Controllers/CompetitionApplicationController';
import { privacy, terms } from '@/actions/App/Http/Controllers/LegalController';
import IdeaPoster from '@/components/pages/competition/IdeaPoster.vue';
import { useForm } from '@inertiajs/vue3';
import { useClipboard } from '@vueuse/core';
import { computed, nextTick, ref } from 'vue';

const props = defineProps<{ minMembers: number; maxMembers: number }>();

const steps = [
    { title: 'Имаш ли идеја?', hint: 'Не мора. Ако имате, напишете ја во една реченица. Ако немате, ќе ја најдеме заедно на 22 декември.' },
    { title: 'Кој е во твојот тим?', hint: `Тим од ${props.minMembers} до ${props.maxMembers} члена.` },
    { title: 'Како да ве добиеме?', hint: 'Ќе ви пишеме и ќе се јавиме само за натпреварот.' },
    { title: 'Уште ова и готово.', hint: 'Учеството е бесплатно.' },
];

/** Which step shows which field, so an error from the server brings the right step back. */
const fieldSteps: Record<string, number> = { idea: 0, team_name: 1, members: 1, phone: 2, email: 2, school: 2 };

const step = ref(0);
const submitted = ref<{ idea: string; teamName: string; members: string[] } | null>(null);
const root = ref<HTMLElement | null>(null);

const form = useForm({
    idea: '',
    team_name: '',
    members: Array.from({ length: props.minMembers }, () => ''),
    phone: '',
    email: '',
    school: '',
    within_age: false,
    agreed: false,
});

const errors = computed(() => form.errors as Record<string, string | undefined>);

const progress = computed(() => {
    if (submitted.value) {
        return 1;
    }

    const done = [
        form.team_name.trim() !== '',
        ...form.members.slice(0, props.minMembers).map((member) => member.trim() !== ''),
        form.phone.trim() !== '',
        form.email.trim() !== '',
        form.within_age,
        form.agreed,
    ];

    return 0.08 + (done.filter(Boolean).length / done.length) * 0.84;
});

function stepErrors(): Record<string, string> {
    const found: Record<string, string> = {};

    if (step.value === 1) {
        if (form.team_name.trim() === '') {
            found.team_name = 'Дајте му име на тимот.';
        }

        form.members.forEach((member, index) => {
            if (member.trim() === '') {
                found[`members.${index}`] = 'Напиши име и презиме.';
            }
        });
    }

    if (step.value === 2) {
        if (form.phone.trim() === '') {
            found.phone = 'Остави телефонски број за да те добиеме.';
        }

        if (form.email.trim() === '') {
            found.email = 'Остави е-пошта за да ти ги пратиме деталите.';
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.trim())) {
            found.email = 'Провери ја е-поштата.';
        }
    }

    return found;
}

/** Brings the form's title right under the fixed navigation, with no empty space above it. */
function reveal(): void {
    root.value?.scrollIntoView({ block: 'start' });
}

/** Called when a step starts to appear: only then does the form have the new step's height. */
async function scrollToForm(): Promise<void> {
    await nextTick();
    reveal();
}

/** Runs once a step is on screen: its first problem, or else its first field, is ready to type in. */
function focusStep(): void {
    const field = root.value?.querySelector<HTMLElement>('[aria-invalid="true"]') ?? root.value?.querySelector<HTMLElement>('[data-first]');

    field?.focus({ preventScroll: true });
}

async function focusFirstError(): Promise<void> {
    await nextTick();
    root.value?.querySelector<HTMLElement>('[aria-invalid="true"]')?.focus();
}

function clearFieldError(event: Event): void {
    const name = (event.target as HTMLInputElement).name;

    if (name) {
        form.clearErrors(name as never);
    }
}

function next(): void {
    form.clearErrors();
    const found = stepErrors();

    if (Object.keys(found).length > 0) {
        form.setError(found as never);
        focusFirstError();

        return;
    }

    if (step.value < steps.length - 1) {
        step.value++;

        return;
    }

    submit();
}

function submit(): void {
    form.post(store.url(), {
        preserveScroll: true,
        onSuccess: () => {
            submitted.value = { idea: form.idea, teamName: form.team_name, members: [...form.members] };
            form.reset();
            step.value = 0;
            scrollToForm();
        },
        onError: (failed) => {
            const wanted = Object.keys(failed).map((field) => fieldSteps[field.split('.')[0]] ?? steps.length - 1);

            step.value = Math.min(...wanted);
            focusFirstError();
        },
    });
}

function addMember(): void {
    form.members.push('');
}

function removeMember(index: number): void {
    form.members.splice(index, 1);
    form.clearErrors();
}

/** Starts with the idea written at the top of the page, if there was one. */
function start(idea: string): void {
    if (submitted.value) {
        return;
    }

    if (idea.trim() !== '') {
        form.idea = idea.trim();
    }

    step.value = 0;
}

defineExpose({ start, reveal });

const invitation = {
    title: 'Сподели идеја, изгради бизнис',
    text: 'Нашиот тим се пријави на „Сподели идеја, изгради бизнис“, натпреварот за идеи на млади во Кочани. Ајде и ти со твојата идеја, се гледаме на 22 декември!',
    url: 'https://adrijanzivkov.org/natprevar',
};

/** The legacy fallback copies even where the Clipboard API is missing, such as plain http or older phones. */
const { copy, copied } = useClipboard({ legacy: true, copiedDuring: 3000 });

/** Opens the phone's share sheet where there is one, and otherwise copies the invitation, so the button always does something. */
async function share(): Promise<void> {
    if (navigator.share && (!navigator.canShare || navigator.canShare(invitation))) {
        try {
            await navigator.share(invitation);

            return;
        } catch (error) {
            if (error instanceof DOMException && error.name === 'AbortError') {
                return;
            }
        }
    }

    await copy(`${invitation.text} ${invitation.url}`);
}

const inputClass =
    'w-full rounded-2xl bg-white/[.05] px-4 py-3.5 text-base text-white ring-1 ring-white/12 outline-none transition duration-200 placeholder:text-white/35 hover:ring-white/25 focus:bg-white/[.08] focus:ring-2 focus:ring-[#bef264] aria-invalid:ring-2 aria-invalid:ring-[#ff8a80]';
</script>

<template>
    <div ref="root" class="-scroll-mt-4">
        <div v-if="submitted" class="grid items-center gap-10 lg:grid-cols-[1fr_24rem] lg:gap-20" role="status">
            <div>
                <h2 class="text-[clamp(2rem,4.4vw,3.25rem)] leading-[1.06] font-semibold tracking-[-0.04em] text-balance">
                    {{ submitted.teamName }}, <span class="text-[#bef264]">пријавени сте.</span>
                </h2>
                <p class="mt-6 max-w-lg text-lg leading-relaxed text-white/65">
                    {{
                        submitted.idea.trim()
                            ? 'Вашата идеја е тука и едвај чекаме да ја слушнеме.'
                            : 'Идејата ќе ја најдеме заедно, токму за тоа е овој ден.'
                    }}
                    Ќе ви се јавиме на телефонот што го оставивте. Дотогаш, размислувајте, цртајте, разговарајте. Се гледаме на 22 декември во Амор,
                    Кочани.
                </p>
                <button
                    type="button"
                    class="mt-9 cursor-pointer rounded-full bg-[#bef264] px-7 py-3.5 text-base font-bold text-[#04140b] transition duration-300 hover:-translate-y-0.5 hover:bg-[#d9f99d] active:scale-95"
                    @click="share"
                >
                    {{ copied ? 'Пораката е копирана, испрати ја на друг тим' : 'Повикај уште некој тим' }}
                </button>
            </div>
            <IdeaPoster
                class="mx-auto w-full max-w-sm"
                :idea="submitted.idea"
                :team-name="submitted.teamName"
                :members="submitted.members"
                :progress="1"
            />
        </div>

        <div v-else>
            <h2 v-reveal>Пријави го <span class="text-[#93a39a]">тимот</span></h2>
            <p v-reveal="80" class="mt-4 max-w-xl text-lg leading-relaxed text-white/65">
                Четири кратки чекори. Бесплатно е, а идеја не ти треба: ќе ја најдеме заедно.
            </p>

            <div class="mt-10 grid gap-12 lg:mt-14 lg:grid-cols-[1fr_22rem] lg:gap-16">
                <form
                    class="relative isolate flex min-h-[32rem] flex-col rounded-[2rem] bg-[#062a18]/80 p-6 text-white shadow-[0_40px_120px_-40px_rgba(190,242,100,.3)] ring-1 ring-white/10 backdrop-blur-sm sm:p-10"
                    novalidate
                    @submit.prevent="next"
                    @input="clearFieldError"
                >
                    <p class="font-mono text-[11px] tracking-[0.16em] text-[#bef264] uppercase">Чекор {{ step + 1 }} од {{ steps.length }}</p>
                    <div
                        class="mt-3 flex gap-1.5"
                        role="progressbar"
                        :aria-valuenow="step + 1"
                        aria-valuemin="1"
                        :aria-valuemax="steps.length"
                        aria-label="Чекор"
                    >
                        <span
                            v-for="(_, index) in steps"
                            :key="index"
                            class="h-1.5 flex-1 rounded-full transition-colors duration-500"
                            :class="index < step ? 'bg-[#bef264]' : index === step ? 'bg-[#bef264]/55' : 'bg-white/10'"
                        ></span>
                    </div>

                    <Transition
                        mode="out-in"
                        enter-active-class="transition duration-400 ease-(--ease-soft) motion-reduce:transition-none"
                        enter-from-class="translate-x-6 opacity-0"
                        leave-active-class="transition duration-150 motion-reduce:transition-none"
                        leave-to-class="-translate-x-4 opacity-0"
                        @enter="scrollToForm"
                        @after-enter="focusStep"
                    >
                        <fieldset :key="step" class="mt-8 min-w-0">
                            <legend
                                class="font-[Montserrat] text-[clamp(1.6rem,3vw,2.3rem)] leading-[1.08] font-black tracking-[-0.02em] text-balance uppercase"
                            >
                                {{ steps[step].title }}
                            </legend>
                            <p class="mt-3 text-base text-white/60">{{ steps[step].hint }}</p>

                            <div v-if="step === 0" class="mt-8">
                                <label for="idea" class="sr-only">Идеја</label>
                                <textarea
                                    id="idea"
                                    name="idea"
                                    v-model="form.idea"
                                    data-first
                                    rows="4"
                                    maxlength="2000"
                                    placeholder="Апликација што…"
                                    :aria-invalid="!!errors.idea"
                                    aria-describedby="idea-error"
                                    :class="[inputClass, 'resize-none text-lg leading-relaxed']"
                                ></textarea>
                                <p id="idea-error" class="mt-2 min-h-5 text-sm text-[#ff8a80]" aria-live="polite">{{ errors.idea }}</p>
                                <p
                                    v-if="!form.idea.trim()"
                                    class="mt-2 flex items-start gap-3 rounded-2xl bg-[#bef264]/[.07] px-4 py-3.5 text-[15px] leading-snug text-white/80 ring-1 ring-[#bef264]/35"
                                >
                                    <span class="font-[Montserrat] text-lg leading-none font-black text-[#bef264]" aria-hidden="true">✓</span>
                                    <span
                                        ><strong class="font-bold text-white">Немате идеја? Нема проблем.</strong> Пријавете се и без неа. Токму за
                                        тоа е овој ден: со менторите ќе ја најдете заедно.</span
                                    >
                                </p>
                            </div>

                            <div v-else-if="step === 1" class="mt-8 space-y-5">
                                <div>
                                    <label for="team_name" class="mb-1.5 block text-sm font-medium text-white/75">Име на тимот</label>
                                    <input
                                        id="team_name"
                                        name="team_name"
                                        v-model="form.team_name"
                                        data-first
                                        type="text"
                                        maxlength="80"
                                        :aria-invalid="!!errors.team_name"
                                        :class="inputClass"
                                    />
                                    <p v-if="errors.team_name" class="mt-2 text-sm text-[#ff8a80]">{{ errors.team_name }}</p>
                                </div>
                                <div v-for="(_, index) in form.members" :key="index">
                                    <label :for="`member-${index}`" class="mb-1.5 block text-sm font-medium text-white/75">
                                        {{ index === 0 ? 'Ти, име и презиме' : `Член ${index + 1}, име и презиме` }}
                                    </label>
                                    <div class="flex items-end gap-3">
                                        <input
                                            :id="`member-${index}`"
                                            :name="`members.${index}`"
                                            v-model="form.members[index]"
                                            type="text"
                                            maxlength="100"
                                            :autocomplete="index === 0 ? 'name' : 'off'"
                                            :aria-invalid="!!errors[`members.${index}`]"
                                            :class="inputClass"
                                        />
                                        <button
                                            v-if="index >= minMembers"
                                            type="button"
                                            class="shrink-0 cursor-pointer py-3 text-sm text-white/60 underline underline-offset-4 hover:text-white"
                                            @click="removeMember(index)"
                                        >
                                            Отстрани
                                        </button>
                                    </div>
                                    <p v-if="errors[`members.${index}`]" class="mt-2 text-sm text-[#ff8a80]">{{ errors[`members.${index}`] }}</p>
                                </div>
                                <p v-if="errors.members" class="text-sm text-[#ff8a80]">{{ errors.members }}</p>
                                <button
                                    v-if="form.members.length < maxMembers"
                                    type="button"
                                    class="cursor-pointer rounded-full border border-dashed border-white/25 px-5 py-2.5 text-[15px] font-bold text-white/80 transition duration-300 hover:border-[#bef264] hover:text-[#bef264]"
                                    @click="addMember"
                                >
                                    + Додај уште еден член
                                </button>
                            </div>

                            <div v-else-if="step === 2" class="mt-8 space-y-5">
                                <div>
                                    <label for="phone" class="mb-1.5 block text-sm font-medium text-white/75">Телефон</label>
                                    <input
                                        id="phone"
                                        name="phone"
                                        v-model="form.phone"
                                        data-first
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
                                    <label for="email" class="mb-1.5 block text-sm font-medium text-white/75">Е-пошта</label>
                                    <input
                                        id="email"
                                        name="email"
                                        v-model="form.email"
                                        type="email"
                                        autocomplete="email"
                                        inputmode="email"
                                        maxlength="255"
                                        placeholder="ime@primer.com"
                                        :aria-invalid="!!errors.email"
                                        :class="inputClass"
                                    />
                                    <p v-if="errors.email" class="mt-2 text-sm text-[#ff8a80]">{{ errors.email }}</p>
                                </div>
                                <div>
                                    <label for="school" class="mb-1.5 block text-sm font-medium text-white/75"
                                        >Училиште или факултет, ако сакаш</label
                                    >
                                    <input
                                        id="school"
                                        name="school"
                                        v-model="form.school"
                                        type="text"
                                        list="schools"
                                        maxlength="150"
                                        :aria-invalid="!!errors.school"
                                        :class="inputClass"
                                    />
                                    <datalist id="schools">
                                        <option value="СОУ „Љупчо Сантов“, Кочани" />
                                        <option value="СОУ „Гошо Викентиев“, Кочани" />
                                    </datalist>
                                    <p v-if="errors.school" class="mt-2 text-sm text-[#ff8a80]">{{ errors.school }}</p>
                                </div>
                            </div>

                            <div v-else class="mt-8 space-y-7">
                                <div>
                                    <label class="flex cursor-pointer items-start gap-4">
                                        <input
                                            v-model="form.within_age"
                                            name="within_age"
                                            type="checkbox"
                                            data-first
                                            class="mt-1 size-5 shrink-0 accent-[#bef264]"
                                            :aria-invalid="!!errors.within_age"
                                        />
                                        <span class="leading-relaxed text-white/75">Сите членови на тимот имаат најмногу 24 години.</span>
                                    </label>
                                    <p v-if="errors.within_age" class="mt-2 text-sm text-[#ff8a80]">{{ errors.within_age }}</p>
                                </div>
                                <div>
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
                                            <a :href="terms.url()" target="_blank" class="text-[#bef264] underline underline-offset-4"
                                                >Условите на користење</a
                                            >
                                            и
                                            <a :href="privacy.url()" target="_blank" class="text-[#bef264] underline underline-offset-4"
                                                >Политиката за приватност</a
                                            >.
                                        </span>
                                    </label>
                                    <p v-if="errors.agreed" class="mt-2 text-sm text-[#ff8a80]">{{ errors.agreed }}</p>
                                </div>
                                <p v-if="errors.closed" class="text-base font-medium text-[#ff8a80]" role="alert">{{ errors.closed }}</p>
                            </div>
                        </fieldset>
                    </Transition>

                    <div class="mt-auto flex items-center gap-6 pt-10">
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="cursor-pointer rounded-full bg-[#bef264] px-8 py-3.5 text-base font-bold text-[#04140b] shadow-[0_18px_50px_-18px_rgba(190,242,100,.6)] transition duration-300 hover:-translate-y-0.5 hover:bg-[#d9f99d] active:scale-95 disabled:cursor-wait disabled:opacity-60"
                        >
                            {{
                                step === 0 && !form.idea.trim()
                                    ? 'Продолжи без идеја →'
                                    : step < steps.length - 1
                                      ? 'Продолжи →'
                                      : form.processing
                                        ? 'Се испраќа…'
                                        : 'Пријави го тимот →'
                            }}
                        </button>
                        <button
                            v-if="step > 0"
                            type="button"
                            class="cursor-pointer py-3.5 text-[15px] text-white/60 underline-offset-4 hover:text-white hover:underline"
                            @click="step--"
                        >
                            Назад
                        </button>
                    </div>
                </form>

                <IdeaPoster
                    class="hidden self-start lg:sticky lg:top-24 lg:flex"
                    :idea="form.idea"
                    :team-name="form.team_name"
                    :members="form.members"
                    :progress="progress"
                />
            </div>
        </div>
    </div>
</template>
