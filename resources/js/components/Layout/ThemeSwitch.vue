<script setup lang="ts">
import { Monitor, Moon, Sun } from 'lucide-vue-next';
import { type Mode, useMode } from '@/composables/useMode';

const { mode, setMode } = useMode();

const options: { value: Mode; label: string; icon: typeof Sun }[] = [
    { value: 'light', label: 'Light', icon: Sun },
    { value: 'dark', label: 'Dark', icon: Moon },
    { value: 'system', label: 'Device', icon: Monitor },
];
</script>

<template>
    <div role="radiogroup" aria-label="Theme" class="flex gap-1">
        <button
            v-for="option in options"
            :key="option.value"
            type="button"
            role="radio"
            :aria-checked="mode === option.value"
            class="flex flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-md px-2 py-1.5 text-[0.9375rem] text-foreground/85 transition-colors hover:bg-accent hover:text-foreground aria-checked:bg-accent aria-checked:font-semibold aria-checked:text-foreground"
            @click="setMode(option.value)"
        >
            <component :is="option.icon" class="size-4" aria-hidden="true" />
            {{ option.label }}
        </button>
    </div>
</template>
