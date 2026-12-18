<script setup lang="ts">
import { edit, index } from '@/actions/App/Http/Controllers/Admin/CompetitionApplicationController';
import PageHeader from '@/components/admin/PageHeader.vue';
import Pagination from '@/components/admin/Pagination.vue';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { Tabs, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { useAdminFilters } from '@/composables/useAdminFilters';
import type { PaginatedInterface } from '@/interfaces/paginated-interface';
import type {
    CompetitionApplicationInterface,
    CompetitionApplicationStatusOptionInterface,
    CompetitionCallStatusOptionInterface,
    CompetitionCallSummaryInterface,
} from '@/interfaces/competition-application-interface';
import { formatDateTime } from '@/lib/formatters';
import { Link, router } from '@inertiajs/vue3';
import { Inbox, Search } from '@lucide/vue';
import { computed } from 'vue';

const props = defineProps<{
    competitionApplications: PaginatedInterface<CompetitionApplicationInterface>;
    statuses: CompetitionApplicationStatusOptionInterface[];
    callStatuses: CompetitionCallStatusOptionInterface[];
    counts: Record<string, number>;
    calls: CompetitionCallSummaryInterface;
    filters: { search: string; status: string };
}>();

const filters = useAdminFilters(index().url, { ...props.filters });

function statusOption(value: string): CompetitionApplicationStatusOptionInterface | undefined {
    return props.statuses.find((status) => status.value === value);
}

function callStatusOption(value: string): CompetitionCallStatusOptionInterface | undefined {
    return props.callStatuses.find((status) => status.value === value);
}

/** How the calls to the accepted teams are going; a note under a number flags what still needs sorting out. */
const callNumbers = computed((): { label: string; value: string; note?: string }[] => [
    { label: 'Јавени тимови', value: `${props.calls.called} / ${props.calls.teams}` },
    { label: 'Потврдени тимови', value: String(props.calls.confirmed) },
    {
        label: 'Не се јавуваат',
        value: String(props.calls.noAnswer),
        note: props.calls.messageSent ? `${props.calls.messageSent} со пратена порака` : '',
    },
    { label: 'Не доаѓаат', value: String(props.calls.declined) },
    { label: 'Учесници што доаѓаат', value: String(props.calls.attending) },
    { label: 'Под 18', value: String(props.calls.minors) },
    { label: 'Носат лаптоп', value: `${props.calls.laptops}`, note: props.calls.withoutLaptop ? `${props.calls.withoutLaptop} без лаптоп` : '' },
]);

/** The t-shirt count for the order to EAM, only the sizes someone picked. */
const tshirtSizes = computed(() => Object.entries(props.calls.tshirts).filter(([, count]) => count > 0));
const tshirtTotal = computed(() => tshirtSizes.value.reduce((sum, [, count]) => sum + count, 0));
</script>

<template>
    <div class="space-y-6">
        <PageHeader title="Пријави за натпревар" description="Тимовите пријавени за „Сподели идеја, изгради бизнис“." />

        <div class="grid grid-cols-2 gap-4 md:grid-cols-4 xl:grid-cols-7">
            <Card v-for="number in callNumbers" :key="number.label" class="gap-1 py-4">
                <CardContent class="px-4">
                    <p class="text-muted-foreground text-sm">{{ number.label }}</p>
                    <p class="mt-1 text-2xl font-semibold tabular-nums">{{ number.value }}</p>
                    <p v-if="number.note" class="text-xs text-amber-700 dark:text-amber-400">{{ number.note }}</p>
                </CardContent>
            </Card>
        </div>

        <Card class="gap-1 py-4">
            <CardContent class="flex flex-wrap items-baseline gap-x-6 gap-y-2 px-4">
                <p class="text-muted-foreground text-sm">Маици за EAM</p>
                <p v-if="tshirtTotal === 0" class="text-muted-foreground text-sm">Уште нема запишани големини.</p>
                <template v-else>
                    <p v-for="[size, count] in tshirtSizes" :key="size" class="tabular-nums">
                        <span class="text-muted-foreground text-sm">{{ size }}</span>
                        <span class="ml-1.5 text-lg font-semibold">{{ count }}</span>
                    </p>
                    <p class="ml-auto text-sm tabular-nums">
                        Вкупно <span class="font-semibold">{{ tshirtTotal }}</span>
                    </p>
                </template>
            </CardContent>
        </Card>

        <Card class="gap-0 py-0">
            <CardContent class="flex flex-col gap-3 border-b p-4 lg:flex-row lg:items-center">
                <Tabs :model-value="filters.status || 'all'" @update:model-value="(value) => (filters.status = value === 'all' ? '' : String(value))">
                    <TabsList class="h-auto max-w-full flex-wrap justify-start">
                        <TabsTrigger value="all">
                            Сите
                            <Badge variant="neutral">{{ counts.all ?? 0 }}</Badge>
                        </TabsTrigger>
                        <TabsTrigger v-for="status in statuses" :key="status.value" :value="status.value">
                            {{ status.label }}
                            <Badge variant="neutral">{{ counts[status.value] ?? 0 }}</Badge>
                        </TabsTrigger>
                    </TabsList>
                </Tabs>

                <div class="relative sm:w-72 lg:ml-auto">
                    <Search class="text-muted-foreground absolute top-1/2 left-2.5 size-4 -translate-y-1/2" />
                    <Input v-model="filters.search" type="search" placeholder="Тим" class="pl-8" aria-label="Пребарај" />
                </div>
            </CardContent>

            <Table>
                <TableHeader>
                    <TableRow>
                        <TableHead class="pl-4">Тим</TableHead>
                        <TableHead>Членови</TableHead>
                        <TableHead>Телефон</TableHead>
                        <TableHead>Идеја</TableHead>
                        <TableHead>Статус</TableHead>
                        <TableHead>Повик</TableHead>
                        <TableHead>Доаѓаат</TableHead>
                        <TableHead>Лаптоп</TableHead>
                        <TableHead class="pr-4">Примено</TableHead>
                    </TableRow>
                </TableHeader>

                <TableBody>
                    <TableRow
                        v-for="application in competitionApplications.data"
                        :key="application.id"
                        class="cursor-pointer"
                        @click="router.visit(edit(application.id).url)"
                    >
                        <TableCell class="pl-4">
                            <Link :href="edit(application.id).url" class="font-medium whitespace-nowrap hover:underline" @click.stop>{{
                                application.team_name
                            }}</Link>
                        </TableCell>
                        <TableCell class="tabular-nums">{{ application.participants_count ?? application.members.length }}</TableCell>
                        <TableCell class="whitespace-nowrap tabular-nums">{{ application.phone }}</TableCell>
                        <TableCell class="text-muted-foreground max-w-md">
                            <p class="truncate" :title="application.idea">
                                {{ application.idea || 'Без идеја, ќе ја најдат на настанот' }}
                            </p>
                        </TableCell>
                        <TableCell>
                            <Badge :variant="statusOption(application.status)?.color ?? 'neutral'">{{
                                statusOption(application.status)?.label ?? application.status
                            }}</Badge>
                        </TableCell>
                        <TableCell>
                            <Badge :variant="callStatusOption(application.call_status)?.color ?? 'neutral'">{{
                                callStatusOption(application.call_status)?.label ?? application.call_status
                            }}</Badge>
                        </TableCell>
                        <TableCell class="whitespace-nowrap tabular-nums"
                            >{{ application.attending_count ?? 0 }} / {{ application.participants_count ?? 0 }}</TableCell
                        >
                        <TableCell :class="application.brings_laptop === false ? 'text-amber-700 dark:text-amber-400' : 'text-muted-foreground'">{{
                            application.brings_laptop === null ? '–' : application.brings_laptop ? 'Да' : 'Не'
                        }}</TableCell>
                        <TableCell class="text-muted-foreground pr-4 whitespace-nowrap tabular-nums">{{
                            formatDateTime(application.created_at)
                        }}</TableCell>
                    </TableRow>

                    <TableRow v-if="competitionApplications.data.length === 0">
                        <TableCell colspan="9" class="h-40 text-center">
                            <div class="text-muted-foreground flex flex-col items-center gap-2">
                                <Inbox class="size-6" />
                                Нема пријави за овие филтри.
                            </div>
                        </TableCell>
                    </TableRow>
                </TableBody>
            </Table>

            <CardContent class="border-t p-4">
                <Pagination :paginator="competitionApplications" />
            </CardContent>
        </Card>
    </div>
</template>
