<script setup lang="ts">
import { ref, type Ref } from 'vue';
import { router } from '@inertiajs/vue3';
import DeleteButton from '@/components/DeleteButton.vue';
import DeleteDialog from '@/components/DeleteDialog.vue';
import { LinkButton } from '@/components/LinkButton';
import ListPanel from '@/components/ListPanel.vue';
import ListRow from '@/components/ListRow.vue';
import PageHeader from '@/components/PageHeader.vue';
import type { Link } from '@/types/portfolio';

const props = defineProps<{ links: Link[] }>();

const deleteDialogOpen: Ref<boolean> = ref(false);
const deleting: Ref<Link | null> = ref(null);

const askToDelete = (link: Link) => {
    deleting.value = link;
    deleteDialogOpen.value = true;
};

const deleteLink = () => {
    deleteDialogOpen.value = false;
    if (deleting.value) router.delete(`/links/${deleting.value.id}`);
};
</script>

<template>
    <PageHeader value="Links" description="Your profiles elsewhere, such as GitHub and LinkedIn.">
        <LinkButton href="/links/new">Add a link</LinkButton>
    </PageHeader>
    <ListPanel :empty="!props.links?.length" empty-text="No links yet. Add your GitHub or LinkedIn profile.">
        <ListRow v-for="link in props.links" :key="link.id" :href="`/links/${link.id}`">
            <template #title>{{ link.name }}</template>
            <template #subtitle>{{ link.url }}</template>
            <template #actions>
                <DeleteButton :name="link.name" @click="askToDelete(link)" />
            </template>
        </ListRow>
    </ListPanel>
    <DeleteDialog
        :title="`Delete ${deleting?.name}?`"
        message="This link will be deleted. This can't be undone."
        v-model="deleteDialogOpen"
        @confirm-delete="deleteLink"
    />
</template>
