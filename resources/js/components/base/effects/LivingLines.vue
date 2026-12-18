<script setup lang="ts">
import { MARK_OUTLINE, MARK_PATH } from '@/lib/competition-logo';
import { useElementVisibility, usePreferredReducedMotion, useResizeObserver } from '@vueuse/core';
import { onBeforeUnmount, onMounted, ref, watch } from 'vue';

/**
 * The lines around the association's mark, drawn as a living field: they breathe, and make room for the pointer.
 */
const props = withDefaults(defineProps<{ showMark?: boolean }>(), { showMark: true });

const canvas = ref<HTMLCanvasElement | null>(null);
const isVisible = useElementVisibility(canvas);
const motion = usePreferredReducedMotion();

const pointer = { x: -9999, y: -9999 };
const eased = { x: -9999, y: -9999 };
let outline: { x: number; y: number; angle: number }[] = [];
let mark: Path2D | null = null;
let width = 0;
let height = 0;
let frame = 0;

function samplePoints(count: number): void {
    const path = document.createElementNS('http://www.w3.org/2000/svg', 'path');

    path.setAttribute('d', MARK_OUTLINE);
    const length = path.getTotalLength();

    outline = Array.from({ length: count }, (_, index) => {
        const point = path.getPointAtLength((index / count) * length);

        return { x: point.x - 83, y: point.y - 83, angle: Math.atan2(point.y - 83, point.x - 83) };
    });
}

function resize(): void {
    if (!canvas.value) {
        return;
    }

    const ratio = Math.min(window.devicePixelRatio || 1, 2);

    width = canvas.value.clientWidth;
    height = canvas.value.clientHeight;
    canvas.value.width = width * ratio;
    canvas.value.height = height * ratio;
    canvas.value.getContext('2d')?.setTransform(ratio, 0, 0, ratio, 0, 0);
    draw(performance.now());
}

function draw(time: number): void {
    const context = canvas.value?.getContext('2d');

    if (!context || outline.length === 0) {
        return;
    }

    const seconds = time / 1000;
    const size = Math.min(width, height) / 100;
    const unit = size * 0.3;
    const centerX = width / 2;
    const centerY = height / 2;
    const rings = width < 500 ? 16 : 24;

    eased.x += (pointer.x - eased.x) * 0.12;
    eased.y += (pointer.y - eased.y) * 0.12;
    context.clearRect(0, 0, width, height);

    for (let ring = rings; ring >= 1; ring--) {
        const scale = unit * (1 + ring * 0.2);
        const fade = 1 - ring / (rings + 1);
        const breath = 0.5 + 0.5 * Math.sin(seconds * 1.1 - ring * 0.42);

        context.beginPath();
        outline.forEach((point, index) => {
            const wave = Math.sin(point.angle * 3 + seconds * 0.7 + ring * 0.3) * (0.4 + ring * 0.22);
            let x = centerX + point.x * scale + Math.cos(point.angle) * wave;
            let y = centerY + point.y * scale + Math.sin(point.angle) * wave;
            const distanceX = x - eased.x;
            const distanceY = y - eased.y;
            const distance = Math.hypot(distanceX, distanceY);

            if (distance < 150 && distance > 0) {
                const push = (1 - distance / 150) ** 2 * 30;

                x += (distanceX / distance) * push;
                y += (distanceY / distance) * push;
            }

            if (index === 0) {
                context.moveTo(x, y);
            } else {
                context.lineTo(x, y);
            }
        });
        context.closePath();
        context.strokeStyle = `rgba(20, 140, 78, ${fade * (0.16 + breath * 0.4)})`;
        context.lineWidth = 1;
        context.stroke();
    }

    if (mark && props.showMark) {
        context.save();
        context.translate(centerX, centerY);
        context.scale(unit, unit);
        context.translate(-83, -83);
        context.fillStyle = '#054a29';
        context.fill(mark);
        context.restore();
    }
}

function loop(time: number): void {
    draw(time);
    frame = requestAnimationFrame(loop);
}

function onPointerMove(event: PointerEvent): void {
    const bounds = canvas.value?.getBoundingClientRect();

    if (!bounds || event.pointerType === 'touch') {
        return;
    }

    if (pointer.x < -999) {
        eased.x = event.clientX - bounds.left;
        eased.y = event.clientY - bounds.top;
    }

    pointer.x = event.clientX - bounds.left;
    pointer.y = event.clientY - bounds.top;
}

useResizeObserver(canvas, resize);

watch([isVisible, motion], ([visible]) => {
    cancelAnimationFrame(frame);

    if (visible && motion.value !== 'reduce') {
        frame = requestAnimationFrame(loop);
    }
});

onMounted(() => {
    samplePoints(window.innerWidth < 640 ? 130 : 200);
    mark = new Path2D(MARK_PATH);
    resize();
    window.addEventListener('pointermove', onPointerMove, { passive: true });
});

onBeforeUnmount(() => {
    cancelAnimationFrame(frame);
    window.removeEventListener('pointermove', onPointerMove);
});
</script>

<template>
    <canvas ref="canvas" class="block size-full" aria-hidden="true"></canvas>
</template>
