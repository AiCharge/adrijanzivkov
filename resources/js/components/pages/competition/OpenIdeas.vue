<script setup lang="ts">
/** Shows how wide the door is: any kind of idea is welcome, the list is only a hint. */
const emit = defineEmits<{ start: [] }>();

const kinds = [
    'Апликација',
    'Онлајн продавница',
    'Игра',
    'Храна',
    'Мода',
    'Спорт',
    'Музика',
    'Туризам',
    'Земјоделство',
    'Екологија',
    'Образование',
    'Здравје',
    'Технологија',
    'Уметност',
    'Услуга за луѓето',
    'Нешто за твоето маало',
];

const tilts = ['-rotate-2', 'rotate-1', '-rotate-1', 'rotate-2', 'rotate-0'];
</script>

<template>
    <div class="grid gap-10 lg:grid-cols-[22rem_1fr] lg:gap-16">
        <div>
            <h2 v-reveal>Секоја идеја <span class="text-[#93a39a]">има место</span></h2>
            <p v-reveal="80" class="mt-5 max-w-sm text-lg leading-relaxed text-[#4c6156]">
                Нема листа на дозволени теми. Мала или голема, за Кочани или за цел свет. Ако за тебе е важна, важна е и за нас.
            </p>
        </div>

        <div class="flex flex-wrap content-start gap-3">
            <span
                v-for="(kind, index) in kinds"
                :key="kind"
                v-reveal="index * 35"
                class="rounded-full bg-white px-4 py-2 text-[15px] font-semibold tracking-tight shadow-[3px_3px_0_0_#054a29] ring-2 ring-[#0a1f14] sm:px-5 sm:py-2.5 sm:text-base"
                :class="tilts[index % tilts.length]"
            >
                {{ kind }}
            </span>
            <button
                v-reveal="kinds.length * 35"
                type="button"
                class="cursor-pointer rounded-full border-2 border-dashed border-[#0a1f14] bg-[#bef264] px-4 py-2 text-[15px] font-extrabold tracking-tight transition duration-300 hover:-translate-y-0.5 hover:-rotate-1 active:scale-95 sm:px-5 sm:py-2.5 sm:text-base"
                @click="emit('start')"
            >
                Нешто сосема ново? Пријави го &rarr;
            </button>
        </div>
    </div>
</template>
