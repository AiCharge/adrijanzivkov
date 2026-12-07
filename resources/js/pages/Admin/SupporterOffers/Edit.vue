<script setup lang="ts">
import { index, update } from '@/actions/App/Http/Controllers/Admin/SupporterOfferController';
import PageHeader from '@/components/admin/PageHeader.vue';
import RecordBackLink from '@/components/admin/RecordBackLink.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Field, FieldError, FieldGroup, FieldLabel } from '@/components/ui/field';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Textarea } from '@/components/ui/textarea';
import type {
    SupporterOfferInterestOptionInterface,
    SupporterOfferInterface,
    SupporterOfferStatusOptionInterface,
} from '@/interfaces/supporter-offer-interface';
import { formatDateTime } from '@/lib/formatters';
import { Link, setLayoutProps, useForm } from '@inertiajs/vue3';
import { Phone, Save } from '@lucide/vue';
import { computed } from 'vue';

const props = defineProps<{
    supporterOffer: SupporterOfferInterface;
    statuses: SupporterOfferStatusOptionInterface[];
    interests: SupporterOfferInterestOptionInterface[];
}>();

setLayoutProps({ breadcrumb: props.supporterOffer.name });

const form = useForm({
    status: props.supporterOffer.status,
    notes: props.supporterOffer.notes ?? '',
});

const savedStatus = computed(() => props.statuses.find((status) => status.value === props.supporterOffer.status));

const chosenInterests = computed(() =>
    props.supporterOffer.interests.map((value) => props.interests.find((interest) => interest.value === value)?.label ?? value),
);

function submit(): void {
    form.put(update(props.supporterOffer.id).url, { preserveScroll: true });
}
</script>

<template>
    <div class="space-y-6">
        <RecordBackLink :href="index().url" label="Поддржувачи" />

        <PageHeader :title="supporterOffer.name" :description="`Примено на ${formatDateTime(supporterOffer.created_at)}`">
            <template #actions>
                <Badge v-if="savedStatus" :variant="savedStatus.color">{{ savedStatus.label }}</Badge>
            </template>
        </PageHeader>

        <div class="grid items-start gap-6 lg:grid-cols-5">
            <Card class="lg:col-span-3">
                <CardHeader>
                    <CardTitle>Понуда</CardTitle>
                </CardHeader>
                <CardContent class="space-y-6">
                    <div class="space-y-2 text-sm">
                        <p class="text-muted-foreground">Што би покриле</p>
                        <ul v-if="chosenInterests.length" class="flex flex-wrap gap-2">
                            <li v-for="interest in chosenInterests" :key="interest">
                                <Badge variant="neutral">{{ interest }}</Badge>
                            </li>
                        </ul>
                        <p v-else class="font-medium">Ништо избрано, да се договориме.</p>
                    </div>
                    <p v-if="supporterOffer.message" class="text-sm leading-relaxed whitespace-pre-line">{{ supporterOffer.message }}</p>
                    <dl class="grid gap-4 text-sm sm:grid-cols-2">
                        <div v-if="supporterOffer.contact_person" class="space-y-1">
                            <dt class="text-muted-foreground">Лице за контакт</dt>
                            <dd class="font-medium">{{ supporterOffer.contact_person }}</dd>
                        </div>
                        <div class="space-y-1">
                            <dt class="text-muted-foreground">Телефонски број</dt>
                            <dd>
                                <a
                                    :href="`tel:${supporterOffer.phone}`"
                                    class="inline-flex items-center gap-1.5 font-medium text-primary hover:underline"
                                >
                                    <Phone class="size-3.5" />
                                    {{ supporterOffer.phone }}
                                </a>
                            </dd>
                        </div>
                        <div v-if="supporterOffer.email" class="space-y-1">
                            <dt class="text-muted-foreground">Е-пошта</dt>
                            <dd>
                                <a :href="`mailto:${supporterOffer.email}`" class="font-medium text-primary hover:underline">{{
                                    supporterOffer.email
                                }}</a>
                            </dd>
                        </div>
                    </dl>
                </CardContent>
            </Card>

            <form class="space-y-6 lg:col-span-2" @submit.prevent="submit">
                <Card>
                    <CardHeader>
                        <CardTitle>Обработка</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <FieldGroup>
                            <Field :data-invalid="!!form.errors.status">
                                <FieldLabel for="status">Статус</FieldLabel>
                                <Select v-model="form.status">
                                    <SelectTrigger id="status" class="w-full" :aria-invalid="!!form.errors.status">
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="status in statuses" :key="status.value" :value="status.value">{{
                                            status.label
                                        }}</SelectItem>
                                    </SelectContent>
                                </Select>
                                <FieldError :errors="[form.errors.status]" />
                            </Field>
                            <Field :data-invalid="!!form.errors.notes">
                                <FieldLabel for="notes">Белешки</FieldLabel>
                                <Textarea id="notes" v-model="form.notes" rows="6" :aria-invalid="!!form.errors.notes" />
                                <FieldError :errors="[form.errors.notes]" />
                            </Field>
                        </FieldGroup>
                    </CardContent>
                </Card>

                <div class="flex justify-end gap-2">
                    <Button variant="outline" as-child>
                        <Link :href="index().url">Назад</Link>
                    </Button>
                    <Button type="submit" :disabled="form.processing">
                        <Save />
                        Зачувај
                    </Button>
                </div>
            </form>
        </div>
    </div>
</template>
