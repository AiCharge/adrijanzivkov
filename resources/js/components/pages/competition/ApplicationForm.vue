<script setup lang="ts">
import { store } from '@/actions/App/Http/Controllers/CompetitionApplicationController';
import { privacy, terms } from '@/actions/App/Http/Controllers/LegalController';
import IdeaPoster from '@/components/pages/competition/IdeaPoster.vue';
import { useForm } from '@inertiajs/vue3';
import { computed, nextTick, ref } from 'vue';

const props = defineProps<{ minMembers: number; maxMembers: number }>();

const steps = [
    { title: 'Која е твојата идеја?', hint: 'Не мора да е совршена. Доволна е и една реченица.' },
    { title: 'Со кого ќе ја создаваш?', hint: `Тим од ${props.minMembers} до ${props.maxMembers} члена.` },
    { title: 'Како да ве добиеме?', hint: 'Ќе се јавиме само за натпреварот.' },
    { title: 'Уште ова и готово.', hint: 'Учеството е бесплатно.' },
];

/** Which step shows which field, so an error from the server brings the right step back. */
const fieldSteps: Record<string, number> = { idea: 0, team_name: 1, members: 1, phone: 2, email: 2, school: 2 };

const step = ref(0);
const submitted = ref<{ idea: string; teamName: string; members: string[] } | null>(null);
const shared = ref(false);
const root = ref<HTMLElement | null>(null);

const form = useForm({
    idea: '',
    team_name: '',
    members: Array.from({ length: props.minMembers }, () => ''),
    phone: '',
    email: '',
    school: '',
    has_minors: null as boolean | null,
    parental_consent: false,
    agreed: false,
});

const errors = computed(() => form.errors as Record<string, string | undefined>);

const progress = computed(() => {
    if (submitted.value) {
        return 1;
    }

    const done = [
        form.idea.trim() !== '',
        form.team_name.trim() !== '',
        ...form.members.slice(0, props.minMembers).map((member) => member.trim() !== ''),
        form.phone.trim() !== '',
        form.has_minors !== null,
        form.agreed,
    ];

    return 0.08 + (done.filter(Boolean).length / done.length) * 0.84;
});

function stepErrors(): Record<string, string> {
    const found: Record<string, string> = {};

    if (step.value === 0 && form.idea.trim() === '') {
        found.idea = 'Напиши ја идејата, доволна е и една реченица.';
    }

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

    if (step.value === 2 && form.phone.trim() === '') {
        found.phone = 'Остави телефонски број за да те добиеме.';
    }

    return found;
}

/** Called when a step starts to appear: only then does the form have the new step's height. */
async function scrollToForm(): Promise<void> {
    await nextTick();
    root.value?.scrollIntoView({ block: 'start' });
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

defineExpose({ start });

async function share(): Promise<void> {
    const data = {
        title: 'Сподели идеја, изгради бизнис',
        text: 'Нашиот тим се пријави на „Сподели идеја, изгради бизнис“, натпреварот за идеи на млади во Кочани. Ајде и ти со твојата идеја, се гледаме на 22 декември!',
        url: window.location.href.split('#')[0],
    };

    if (navigator.share) {
        await navigator.share(data).catch(() => undefined);

        return;
    }

    await navigator.clipboard.writeText(data.url);
    shared.value = true;
}

const inputClass =
    'w-full rounded-xl bg-white px-4 py-3 text-base text-[#0a1f14] ring-1 ring-[#0a1f14]/15 outline-none transition placeholder:text-[#93a39a] hover:ring-[#0a1f14]/30 focus:ring-2 focus:ring-[#1f9d5b] aria-invalid:ring-[#d6453a]';
</script>

<template>
    <div ref="root" class="scroll-mt-0">
        <div v-if="submitted" class="grid items-center gap-10 lg:grid-cols-[1fr_24rem] lg:gap-20" role="status">
            <div>
                <h2 class="text-[clamp(2rem,4.4vw,3.25rem)] leading-[1.06] font-semibold tracking-[-0.04em] text-balance">
                    {{ submitted.teamName }}, <span class="text-[#148c4e]">пријавени сте.</span>
                </h2>
                <p class="mt-6 max-w-lg text-lg leading-relaxed text-[#4c6156]">
                    Вашата идеја е тука и едвај чекаме да ја слушнеме. Ќе ви се јавиме на телефонот што го оставивте. Дотогаш, размислувајте, цртајте,
                    разговарајте. Се гледаме на 22 декември во Амор, Кочани.
                </p>
                <button
                    type="button"
                    class="mt-9 cursor-pointer rounded-xl bg-[#054a29] px-6 py-3.5 text-[15px] font-medium text-white transition hover:bg-[#0b6a3d] active:scale-[.98]"
                    @click="share"
                >
                    {{ shared ? 'Линкот е копиран' : 'Повикај уште некој тим' }}
                </button>
            </div>
            <IdeaPoster class="mx-auto max-w-sm" :idea="submitted.idea" :team-name="submitted.teamName" :members="submitted.members" :progress="1" />
        </div>

        <div v-else class="grid gap-12 lg:grid-cols-[1fr_24rem] lg:gap-20">
            <form class="relative isolate flex min-h-[30rem] flex-col" novalidate @submit.prevent="next" @input="clearFieldError">
                <div
                    class="flex gap-1.5"
                    role="progressbar"
                    :aria-valuenow="step + 1"
                    aria-valuemin="1"
                    :aria-valuemax="steps.length"
                    aria-label="Чекор"
                >
                    <span
                        v-for="(_, index) in steps"
                        :key="index"
                        class="h-0.5 flex-1 transition-colors duration-500"
                        :class="index <= step ? 'bg-[#1f9d5b]' : 'bg-[#0a1f14]/10'"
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
                    <fieldset :key="step" class="mt-9 min-w-0">
                        <legend class="text-[clamp(1.75rem,3.4vw,2.5rem)] leading-[1.1] font-semibold tracking-[-0.035em] text-balance">
                            {{ steps[step].title }}
                        </legend>
                        <p class="mt-3 text-base text-[#5d7066]">{{ steps[step].hint }}</p>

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
                            <p id="idea-error" class="mt-2 min-h-5 text-sm text-[#c2372c]" aria-live="polite">{{ errors.idea }}</p>
                        </div>

                        <div v-else-if="step === 1" class="mt-8 space-y-5">
                            <div>
                                <label for="team_name" class="mb-1.5 block text-sm font-medium text-[#3f5348]">Име на тимот</label>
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
                                <p v-if="errors.team_name" class="mt-2 text-sm text-[#c2372c]">{{ errors.team_name }}</p>
                            </div>
                            <div v-for="(_, index) in form.members" :key="index">
                                <label :for="`member-${index}`" class="mb-1.5 block text-sm font-medium text-[#3f5348]">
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
                                        class="shrink-0 cursor-pointer py-3 text-sm text-[#5d7066] underline underline-offset-4 hover:text-[#0a1f14]"
                                        @click="removeMember(index)"
                                    >
                                        Отстрани
                                    </button>
                                </div>
                                <p v-if="errors[`members.${index}`]" class="mt-2 text-sm text-[#c2372c]">{{ errors[`members.${index}`] }}</p>
                            </div>
                            <p v-if="errors.members" class="text-sm text-[#c2372c]">{{ errors.members }}</p>
                            <button
                                v-if="form.members.length < maxMembers"
                                type="button"
                                class="cursor-pointer text-base font-medium text-[#148c4e] underline underline-offset-4 hover:text-[#0a1f14]"
                                @click="addMember"
                            >
                                Додај уште еден член
                            </button>
                        </div>

                        <div v-else-if="step === 2" class="mt-8 space-y-5">
                            <div>
                                <label for="phone" class="mb-1.5 block text-sm font-medium text-[#3f5348]">Телефон</label>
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
                                <p v-if="errors.phone" class="mt-2 text-sm text-[#c2372c]">{{ errors.phone }}</p>
                            </div>
                            <div>
                                <label for="email" class="mb-1.5 block text-sm font-medium text-[#3f5348]">Е-пошта, ако сакаш</label>
                                <input
                                    id="email"
                                    name="email"
                                    v-model="form.email"
                                    type="email"
                                    autocomplete="email"
                                    maxlength="255"
                                    :aria-invalid="!!errors.email"
                                    :class="inputClass"
                                />
                                <p v-if="errors.email" class="mt-2 text-sm text-[#c2372c]">{{ errors.email }}</p>
                            </div>
                            <div>
                                <label for="school" class="mb-1.5 block text-sm font-medium text-[#3f5348]">Училиште или факултет, ако сакаш</label>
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
                                <p v-if="errors.school" class="mt-2 text-sm text-[#c2372c]">{{ errors.school }}</p>
                            </div>
                        </div>

                        <div v-else class="mt-8 space-y-7">
                            <div role="radiogroup" aria-labelledby="minors-label">
                                <p id="minors-label" class="text-lg font-medium">Дали некој од тимот има помалку од 18 години?</p>
                                <div class="mt-4 flex gap-3">
                                    <label
                                        v-for="option in [
                                            { label: 'Да', value: true },
                                            { label: 'Не', value: false },
                                        ]"
                                        :key="option.label"
                                        class="cursor-pointer rounded-xl px-8 py-3 text-[15px] font-medium ring-1 transition has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-[#1f9d5b]"
                                        :class="
                                            form.has_minors === option.value
                                                ? 'bg-[#054a29] text-white ring-[#054a29]'
                                                : 'ring-[#0a1f14]/15 hover:ring-[#0a1f14]/40'
                                        "
                                    >
                                        <input
                                            v-model="form.has_minors"
                                            type="radio"
                                            name="has_minors"
                                            class="sr-only"
                                            :value="option.value"
                                            :aria-invalid="!!errors.has_minors"
                                            @change="form.clearErrors('has_minors', 'parental_consent')"
                                        />
                                        {{ option.label }}
                                    </label>
                                </div>
                                <p v-if="errors.has_minors" class="mt-3 text-sm text-[#c2372c]">{{ errors.has_minors }}</p>
                            </div>

                            <div v-if="form.has_minors">
                                <label class="flex cursor-pointer items-start gap-4">
                                    <input
                                        v-model="form.parental_consent"
                                        name="parental_consent"
                                        type="checkbox"
                                        class="mt-1 size-5 shrink-0 accent-[#148c4e]"
                                        :aria-invalid="!!errors.parental_consent"
                                    />
                                    <span class="leading-relaxed text-[#3f5348]"
                                        >Родителите на членовите помлади од 18 години се согласни и ќе донесеме потпишана согласност.</span
                                    >
                                </label>
                                <p v-if="errors.parental_consent" class="mt-2 text-sm text-[#c2372c]">{{ errors.parental_consent }}</p>
                            </div>

                            <div>
                                <label class="flex cursor-pointer items-start gap-4">
                                    <input
                                        v-model="form.agreed"
                                        name="agreed"
                                        type="checkbox"
                                        class="mt-1 size-5 shrink-0 accent-[#148c4e]"
                                        :aria-invalid="!!errors.agreed"
                                    />
                                    <span class="leading-relaxed text-[#3f5348]">
                                        Се согласувам со
                                        <a :href="terms.url()" target="_blank" class="text-[#148c4e] underline underline-offset-4"
                                            >Условите на користење</a
                                        >
                                        и
                                        <a :href="privacy.url()" target="_blank" class="text-[#148c4e] underline underline-offset-4"
                                            >Политиката за приватност</a
                                        >.
                                    </span>
                                </label>
                                <p v-if="errors.agreed" class="mt-2 text-sm text-[#c2372c]">{{ errors.agreed }}</p>
                            </div>
                            <p v-if="errors.closed" class="text-base font-medium text-[#c2372c]" role="alert">{{ errors.closed }}</p>
                        </div>
                    </fieldset>
                </Transition>

                <div class="mt-auto flex items-center gap-6 pt-10">
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="cursor-pointer rounded-xl bg-[#054a29] px-6 py-3.5 text-[15px] font-medium text-white transition hover:bg-[#0b6a3d] active:scale-[.98] disabled:cursor-wait disabled:opacity-60"
                    >
                        {{ step < steps.length - 1 ? 'Продолжи' : form.processing ? 'Се испраќа…' : 'Пријави го тимот' }}
                    </button>
                    <button
                        v-if="step > 0"
                        type="button"
                        class="cursor-pointer py-3.5 text-[15px] text-[#5d7066] underline-offset-4 hover:text-[#0a1f14] hover:underline"
                        @click="step--"
                    >
                        Назад
                    </button>
                </div>
            </form>

            <IdeaPoster
                class="hidden self-start lg:sticky lg:top-16 lg:flex"
                :idea="form.idea"
                :team-name="form.team_name"
                :members="form.members"
                :progress="progress"
            />
        </div>
    </div>
</template>
