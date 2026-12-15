<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import FormPanel from '@/components/FormPanel.vue';
import PageHeader from '@/components/PageHeader.vue';
import Button from '@/components/ui/button/Button.vue';

const props = defineProps<{ site: 'cv' | 'portfolio'; canDeploy: boolean; actionsUrl: string }>();

const copy = {
    cv: {
        description: 'Publish your changes to the CV site.',
        text: "The CV is built ahead of time from the data here, so deploy again after you change your profile, skills or work experience, or create a new PDF. It takes a few minutes to go live.",
        button: 'Deploy CV',
    },
    portfolio: {
        description: 'Publish your changes to the portfolio site.',
        text: "The portfolio's About, Projects and Contact pages are built ahead of time from the data here, so deploy again after you change them. It takes a few minutes to go live.",
        button: 'Deploy portfolio',
    },
};

const text = computed(() => copy[props.site]);
const deploying = ref(false);

const deploy = () => {
    router.post(`/${props.site}/deploy`, {}, { onStart: () => (deploying.value = true), onFinish: () => (deploying.value = false) });
};
</script>

<template>
    <PageHeader value="Deploy" :site="site" :description="text.description" />
    <FormPanel>
        <p class="text-[0.9375rem] text-muted-foreground">{{ text.text }}</p>
        <p v-if="!canDeploy" class="mt-4 text-[0.9375rem] text-muted-foreground">The demo account can't deploy the site.</p>
        <div class="mt-4 flex flex-wrap items-center gap-4">
            <Button class="cursor-pointer" :disabled="!canDeploy || deploying" @click="deploy()">{{ text.button }}</Button>
            <a
                :href="actionsUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="text-[0.9375rem] underline underline-offset-2"
                :class="site === 'cv' ? 'hover:text-cv' : 'hover:text-portfolio'"
            >
                View deploys on GitHub
            </a>
        </div>
    </FormPanel>
</template>
