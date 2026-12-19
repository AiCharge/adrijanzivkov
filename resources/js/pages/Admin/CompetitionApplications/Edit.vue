<script setup lang="ts">
import { edit, index, update } from '@/actions/App/Http/Controllers/Admin/CompetitionApplicationController';
import PageHeader from '@/components/admin/PageHeader.vue';
import ChoiceButtons from '@/components/admin/ChoiceButtons.vue';
import RecordBackLink from '@/components/admin/RecordBackLink.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Collapsible, CollapsibleContent, CollapsibleTrigger } from '@/components/ui/collapsible';
import { Field, FieldError, FieldGroup, FieldLabel } from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import type {
    CompetitionApplicationInterface,
    CompetitionApplicationStatusOptionInterface,
    CompetitionCallStatusOptionInterface,
} from '@/interfaces/competition-application-interface';
import { formatDateTime } from '@/lib/formatters';
import { router, setLayoutProps, useForm } from '@inertiajs/vue3';
import { ArrowRight, Check, ChevronRight, Copy, Phone, Plus, Save, Trash2 } from '@lucide/vue';
import { computed, ref } from 'vue';

const props = defineProps<{
    competitionApplication: CompetitionApplicationInterface;
    statuses: CompetitionApplicationStatusOptionInterface[];
    callStatuses: CompetitionCallStatusOptionInterface[];
    tshirtSizes: string[];
    minorFromYear: number;
    nextToCall: number | null;
}>();

setLayoutProps({ breadcrumb: props.competitionApplication.team_name });

/** A yes/no the caller may not have asked yet. */
type Answer = 'unknown' | 'yes' | 'no';

interface ParticipantRow {
    id: number | null;
    submitted_name: string | null;
    name: string;
    email: string;
    birth_year: string;
    is_minor: Answer;
    is_attending: Answer;
    tshirt_size: string;
}

const maxMembers = 5;

const yesNo: { value: Answer; label: string }[] = [
    { value: 'yes', label: 'Да' },
    { value: 'no', label: 'Не' },
];

/** The sizes as buttons; an empty value means the size is not known yet. */
const sizes = computed(() => props.tshirtSizes.map((size) => ({ value: size, label: size })));

/** The ways a call can end, as buttons; „not called“ is only where every team starts. */
const callResults = computed(() => props.callStatuses.filter((status) => status.value !== 'not_called'));

function toAnswer(value: boolean | null): Answer {
    if (value === null) {
        return 'unknown';
    }

    return value ? 'yes' : 'no';
}

function fromAnswer(answer: Answer): boolean | null {
    return answer === 'unknown' ? null : answer === 'yes';
}

const form = useForm({
    status: props.competitionApplication.status,
    call_status: props.competitionApplication.call_status,
    brings_laptop: toAnswer(props.competitionApplication.brings_laptop),
    email: props.competitionApplication.email ?? '',
    notes: props.competitionApplication.notes ?? '',
    participants: (props.competitionApplication.participants ?? []).map((participant): ParticipantRow => ({
        id: participant.id,
        submitted_name: participant.submitted_name,
        name: participant.name,
        email: participant.email ?? '',
        birth_year: participant.birth_year === null ? '' : String(participant.birth_year),
        is_minor: toAnswer(participant.is_minor),
        is_attending: toAnswer(participant.is_attending),
        tshirt_size: participant.tshirt_size ?? '',
    })),
});

const errors = computed(() => form.errors as Record<string, string | undefined>);

const savedStatus = computed(() => props.statuses.find((status) => status.value === props.competitionApplication.status));
const savedCallStatus = computed(() => props.callStatuses.find((status) => status.value === props.competitionApplication.call_status));

/** The year in which someone may be 17 or 18 on the day, depending on their birthday. */
const borderYear = computed(() => props.minorFromYear - 1);

/** A clear year of birth answers „Под 18“ by itself; the border year needs the date, so it is left to the caller. */
function setBirthYear(row: ParticipantRow, value: string | number): void {
    row.birth_year = String(value).trim();
    const year = Number(row.birth_year);

    if (!/^\d{4}$/.test(row.birth_year)) {
        return;
    }

    if (year >= props.minorFromYear) {
        row.is_minor = 'yes';
    } else if (year < borderYear.value) {
        row.is_minor = 'no';
    }
}

function addParticipant(): void {
    form.participants.push({
        id: null,
        submitted_name: null,
        name: '',
        email: '',
        birth_year: '',
        is_minor: 'unknown',
        is_attending: 'unknown',
        tshirt_size: '',
    });
}

function removeParticipant(position: number): void {
    form.participants.splice(position, 1);
}

/** Saves, and with goToNext opens the next team still to call, so the caller can go down the list without searching. */
function submit(goToNext = false): void {
    form.transform((data) => ({
        ...data,
        brings_laptop: fromAnswer(data.brings_laptop),
        email: data.email.trim() === '' ? null : data.email.trim(),
        participants: data.participants.map((row) => ({
            id: row.id,
            name: row.name,
            email: row.email.trim() === '' ? null : row.email.trim(),
            birth_year: row.birth_year === '' ? null : Number(row.birth_year),
            is_minor: fromAnswer(row.is_minor),
            is_attending: fromAnswer(row.is_attending),
            tshirt_size: row.tshirt_size === '' ? null : row.tshirt_size,
        })),
    })).put(update(props.competitionApplication.id).url, {
        preserveScroll: true,
        onSuccess: () => {
            if (goToNext && props.nextToCall) {
                router.visit(edit(props.nextToCall).url);
            }
        },
    });
}

const message =
    'Здраво! Од Здружение „Адријан Живков“: вашиот тим е прифатен на „Сподели идеја, изгради бизнис“. Вторник, 22.12, Амор, ул. Крижевска 15А, Кочани. Регистрација 10:30, почеток 11:00. Ве молиме пратете ни го целото име и презиме, е-поштата, годиштето и големината на маица (XS–XXL) на секој член, потврдете дали доаѓаат сите и дали ќе донесете барем еден лаптоп.';

const copied = ref(false);

async function copyMessage(): Promise<void> {
    await navigator.clipboard.writeText(message);
    copied.value = true;
    setTimeout(() => (copied.value = false), 2000);
}

const say = [
    '„Здраво, јас сум ___ од Здружение „Адријан Живков“. Ве барам за натпреварот „Сподели идеја, изгради бизнис“.“',
    '„Вашиот тим е прифатен, честитки!“',
    '„Се гледаме во вторник, 22 декември, во Амор, ул. Крижевска 15А, Кочани (Лесна индустрија). Регистрација од 10:30, почеток во 11:00, крај околу 18:30.“',
    '„Цел ден ќе фотографираме и снимаме.“',
];

const ask = [
    '„Ќе ви ги прочитам имињата како ги напишавте.“ За секој член: дали доаѓа, дали името е точно (ако не е, поправи го на кирилица, со него ги печатиме акредитациите и сертификатите) и кое годиште е.',
    'Ако некој е 2008 годиште, прашај го денот: роден/а по 22.12.2008 значи под 18. Тогаш треба согласност од родител, што ќе ја пратиме на е-пошта.',
    'Ако некој е 2001 годиште или постар, запиши го во белешките и кажи му дека ќе му се јавиме (натпреварот е до 24 години).',
    'Која големина на маица носи секој член (XS, S, M, L, XL, XXL)? Маицата ја добиваат на настанот.',
    '„Дали ќе донесете барем еден лаптоп? Ќе ви треба за да ја подготвите презентацијата.“ Доволен е еден по тим. Ако немаат, запиши „Не“, ќе најдеме решение.',
    'Земи ја е-поштата на секој член: на неа ќе му го пратиме сертификатот.',
    'Ако нешто се смени и некој не може да дојде, да ни се јави најдоцна до 21.12.',
];

const doubles = [
    'Hub Crew (#10 и #11) е ист тим, пријавен двапати. Јави се само на #10, а #11 нека остане на „Резерва“.',
    'Gorilla (#35) и Lumen (#36) се истите тројца со две идеи. Еден тим, една идеја: прашај со кое име и со која идеја доаѓаат, а другата пријава стави ја на „Одбиено“.',
    'Денис Божинов и Теодор Христов се и во #4 NextLevel4 и во #39 ParkSpot. Секој може да биде само во еден тим, а тимот мора да има најмалку 3 члена. Предлог: едниот во NextLevel4, другиот во ParkSpot, па двата тима имаат по 3. Отстрани го членот од тимот каде што не е.',
];
</script>

<template>
    <div class="mx-auto max-w-3xl space-y-6">
        <RecordBackLink :href="index().url" label="Сите тимови" />

        <PageHeader :title="competitionApplication.team_name" :description="`Пријавени на ${formatDateTime(competitionApplication.created_at)}`">
            <template #actions>
                <Badge v-if="savedStatus" :variant="savedStatus.color">{{ savedStatus.label }}</Badge>
                <Badge v-if="savedCallStatus" :variant="savedCallStatus.color">{{ savedCallStatus.label }}</Badge>
            </template>
        </PageHeader>

        <Card>
            <CardHeader>
                <CardTitle class="text-lg">1. Јави се</CardTitle>
                <CardDescription>Притисни на бројот за да се јавиш од телефон.</CardDescription>
            </CardHeader>
            <CardContent class="space-y-4">
                <Button size="lg" class="h-14 w-full text-xl tabular-nums sm:w-auto sm:px-8" as-child>
                    <a :href="`tel:${competitionApplication.phone}`">
                        <Phone class="size-5" />
                        {{ competitionApplication.phone }}
                    </a>
                </Button>
                <p v-if="competitionApplication.school" class="text-muted-foreground text-sm">{{ competitionApplication.school }}</p>

                <Collapsible v-slot="{ open }" default-open class="rounded-lg border">
                    <CollapsibleTrigger class="flex w-full items-center gap-2 px-4 py-3 text-left font-semibold">
                        <ChevronRight class="size-4 transition-transform" :class="open ? 'rotate-90' : ''" />
                        Што да кажеш и што да прашаш
                    </CollapsibleTrigger>
                    <CollapsibleContent>
                        <div class="space-y-5 border-t px-4 py-4 text-sm leading-relaxed">
                            <div>
                                <h3 class="mb-2 font-semibold">Кажи</h3>
                                <ol class="list-decimal space-y-1.5 pl-5 italic">
                                    <li v-for="line in say" :key="line">{{ line }}</li>
                                </ol>
                            </div>
                            <div>
                                <h3 class="mb-2 font-semibold">Прашај</h3>
                                <ol class="list-decimal space-y-1.5 pl-5">
                                    <li v-for="line in ask" :key="line">{{ line }}</li>
                                </ol>
                            </div>
                            <div>
                                <h3 class="mb-2 font-semibold">Тимови пријавени двапати</h3>
                                <ul class="list-disc space-y-1.5 pl-5">
                                    <li v-for="line in doubles" :key="line">{{ line }}</li>
                                </ul>
                            </div>
                        </div>
                    </CollapsibleContent>
                </Collapsible>

                <div class="bg-muted/60 rounded-lg p-4 text-sm">
                    <p class="font-semibold">Ако не се јавуваат, прати им порака (SMS или Viber):</p>
                    <p class="mt-2 italic">{{ message }}</p>
                    <Button type="button" variant="outline" size="sm" class="mt-3" @click="copyMessage">
                        <Check v-if="copied" />
                        <Copy v-else />
                        {{ copied ? 'Копирано' : 'Копирај ја пораката' }}
                    </Button>
                </div>
            </CardContent>
        </Card>

        <form class="space-y-6" @submit.prevent="submit()">
            <Card>
                <CardHeader>
                    <CardTitle class="text-lg">2. Членови</CardTitle>
                    <CardDescription>
                        За секој член: дали доаѓа, точното име на кирилица (со него ги печатиме акредитациите), е-поштата (на неа го праќаме
                        сертификатот), годиштето и големината на маица.
                    </CardDescription>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div v-for="(row, position) in form.participants" :key="row.id ?? `new-${position}`" class="space-y-4 rounded-lg border p-4">
                        <Field :data-invalid="!!errors[`participants.${position}.name`]">
                            <FieldLabel :for="`participant-${position}-name`">Име и презиме</FieldLabel>
                            <Input
                                :id="`participant-${position}-name`"
                                v-model="row.name"
                                class="h-11 text-base"
                                :aria-invalid="!!errors[`participants.${position}.name`]"
                            />
                            <p v-if="row.submitted_name && row.submitted_name !== row.name" class="text-muted-foreground text-xs">
                                Се пријавил/а како: {{ row.submitted_name }}
                            </p>
                            <FieldError :errors="[errors[`participants.${position}.name`]]" />
                        </Field>

                        <Field :data-invalid="!!errors[`participants.${position}.email`]">
                            <FieldLabel :for="`participant-${position}-email`">Е-пошта</FieldLabel>
                            <Input
                                :id="`participant-${position}-email`"
                                v-model="row.email"
                                type="email"
                                class="h-11 text-base"
                                :aria-invalid="!!errors[`participants.${position}.email`]"
                            />
                            <FieldError :errors="[errors[`participants.${position}.email`]]" />
                        </Field>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <Field>
                                <FieldLabel>Доаѓа?</FieldLabel>
                                <ChoiceButtons v-model="row.is_attending" :options="yesNo" clearable clear-value="unknown" label="Доаѓа?" />
                            </Field>
                            <Field :data-invalid="!!errors[`participants.${position}.birth_year`]">
                                <FieldLabel :for="`participant-${position}-year`">Годиште</FieldLabel>
                                <Input
                                    :id="`participant-${position}-year`"
                                    :model-value="row.birth_year"
                                    inputmode="numeric"
                                    maxlength="4"
                                    placeholder="на пр. 2007"
                                    class="h-9 w-32 text-base"
                                    :aria-invalid="!!errors[`participants.${position}.birth_year`]"
                                    @update:model-value="(value) => setBirthYear(row, value)"
                                />
                                <FieldError :errors="[errors[`participants.${position}.birth_year`]]" />
                            </Field>
                            <Field>
                                <FieldLabel>Под 18 години?</FieldLabel>
                                <ChoiceButtons v-model="row.is_minor" :options="yesNo" clearable clear-value="unknown" label="Под 18 години?" />
                            </Field>
                        </div>

                        <Field>
                            <FieldLabel>Маица</FieldLabel>
                            <ChoiceButtons v-model="row.tshirt_size" :options="sizes" clearable clear-value="" label="Големина на маица" />
                        </Field>

                        <p
                            v-if="row.birth_year === String(borderYear)"
                            class="rounded-md bg-amber-500/10 px-3 py-2 text-sm text-amber-700 dark:text-amber-400"
                        >
                            Прашај го датумот на раѓање: ако е роден/а по 22.12.{{ borderYear }}, притисни „Да“ кај „Под 18 години?“.
                        </p>

                        <Button
                            type="button"
                            variant="ghost"
                            size="sm"
                            class="text-muted-foreground hover:text-destructive"
                            @click="removeParticipant(position)"
                        >
                            <Trash2 />
                            Отстрани го членот од тимот
                        </Button>
                    </div>

                    <p v-if="form.participants.length === 0" class="text-muted-foreground text-sm">Нема членови.</p>
                    <FieldError :errors="[errors.participants]" />

                    <Button type="button" variant="outline" :disabled="form.participants.length >= maxMembers" @click="addParticipant">
                        <Plus />
                        Додај член
                    </Button>
                </CardContent>
            </Card>

            <Card>
                <CardHeader>
                    <CardTitle class="text-lg">3. Како заврши повикот?</CardTitle>
                </CardHeader>
                <CardContent>
                    <FieldGroup>
                        <Field :data-invalid="!!form.errors.call_status">
                            <ChoiceButtons v-model="form.call_status" :options="callResults" label="Како заврши повикот?" />
                            <p v-if="competitionApplication.called_at" class="text-muted-foreground text-xs">
                                Прв повик: {{ formatDateTime(competitionApplication.called_at) }}
                            </p>
                            <FieldError :errors="[form.errors.call_status]" />
                        </Field>
                        <Field :data-invalid="!!form.errors.brings_laptop">
                            <FieldLabel>Носат барем еден лаптоп?</FieldLabel>
                            <ChoiceButtons
                                v-model="form.brings_laptop"
                                :options="yesNo"
                                clearable
                                clear-value="unknown"
                                label="Носат барем еден лаптоп?"
                            />
                            <FieldError :errors="[form.errors.brings_laptop]" />
                        </Field>
                        <Field :data-invalid="!!form.errors.email">
                            <FieldLabel for="email">Е-пошта на тимот</FieldLabel>
                            <Input id="email" v-model="form.email" type="email" class="h-11 text-base" :aria-invalid="!!form.errors.email" />
                            <FieldError :errors="[form.errors.email]" />
                        </Field>
                        <Field :data-invalid="!!form.errors.notes">
                            <FieldLabel for="notes">Белешки</FieldLabel>
                            <Textarea
                                id="notes"
                                v-model="form.notes"
                                rows="4"
                                placeholder="Сè што е важно: од каде патуваат, кој тим и која идеја избраа…"
                                :aria-invalid="!!form.errors.notes"
                            />
                            <FieldError :errors="[form.errors.notes]" />
                        </Field>
                        <Field :data-invalid="!!form.errors.status">
                            <FieldLabel for="status">Статус на пријавата</FieldLabel>
                            <Select v-model="form.status">
                                <SelectTrigger id="status" class="w-full sm:w-60" :aria-invalid="!!form.errors.status">
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="status in statuses" :key="status.value" :value="status.value">{{ status.label }}</SelectItem>
                                </SelectContent>
                            </Select>
                            <p class="text-muted-foreground text-xs">Остави „Прифатено“. Смени само за тимовите пријавени двапати.</p>
                            <FieldError :errors="[form.errors.status]" />
                        </Field>
                    </FieldGroup>
                </CardContent>
            </Card>

            <div class="bg-background/95 sticky bottom-0 z-20 -mx-2 rounded-t-xl border-t px-2 backdrop-blur">
                <div class="flex flex-wrap items-center justify-end gap-2 py-3">
                    <Button type="submit" size="lg" variant="outline" :disabled="form.processing">
                        <Save />
                        Зачувај
                    </Button>
                    <Button v-if="nextToCall" type="button" size="lg" :disabled="form.processing" @click="submit(true)">
                        Зачувај и следен тим
                        <ArrowRight />
                    </Button>
                </div>
            </div>
        </form>
    </div>
</template>
