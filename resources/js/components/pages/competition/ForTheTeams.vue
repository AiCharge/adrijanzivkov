<script setup lang="ts">
/**
 * What the accepted teams need for the day, once applications are closed: the same facts they heard on the phone,
 * so they can check them again without calling. It never says how many teams there are.
 */
const phone = '+389 77 720 475';
const phoneUrl = `tel:${phone.replaceAll(' ', '')}`;

const items = [
    { title: 'Кога', text: 'Вторник, 22 декември. Регистрација од 10:30, почеток во 11:00, крај околу 18:30.' },
    { title: 'Лаптоп', text: 'Барем еден по тим, за да ја подготвите презентацијата. Ако немате, јавете ни се и ќе најдеме решение.' },
    { title: 'Под 18 години', text: 'Донесете ја согласноста од родител, потпишана. Ја испративме на вашата е-пошта.' },
    { title: 'Маица', text: 'Секој член ја добива маицата на натпреварот при регистрацијата.' },
];
</script>

<template>
    <div class="mt-14 lg:mt-20">
        <p v-reveal class="font-mono text-xs tracking-[0.2em] text-[#bef264] uppercase">За тимовите</p>
        <h2 v-reveal class="mt-3 max-w-2xl text-[clamp(1.5rem,2.8vw,2rem)] leading-[1.15] font-semibold tracking-[-0.03em]">
            Сè што треба да знаете <span class="text-[#93a39a]">за 22 декември.</span>
        </h2>

        <ul class="mt-8 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <li v-for="(item, index) in items" :key="item.title" v-reveal="index * 80" class="rounded-3xl bg-white/[.04] p-6 ring-1 ring-white/10">
                <p class="font-[Montserrat] text-sm font-black tracking-[0.06em] text-[#bef264] uppercase">{{ item.title }}</p>
                <p class="mt-3 leading-relaxed text-white/75">{{ item.text }}</p>
            </li>
        </ul>

        <p v-reveal class="mt-6 text-white/65">
            Некој од тимот не може да дојде? Јавете се на Славче најдоцна до 21 декември:
            <a :href="phoneUrl" class="font-semibold text-[#bef264] tabular-nums hover:underline">{{ phone }}</a>
        </p>
    </div>
</template>
