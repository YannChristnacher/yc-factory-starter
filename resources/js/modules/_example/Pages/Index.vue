<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import TaskForm from '@/modules/_example/Components/TaskForm/TaskForm.vue';
import TaskItem from '@/modules/_example/Components/TaskItem/TaskItem.vue';
import type { IndexProps } from '@/modules/_example/Types/task.type';
import { usePageMeta } from '@/modules/core/Services/page.service';

defineProps<IndexProps>();

const { title, breadcrumbs } = usePageMeta();
</script>

<template>
    <Head :title="title" />
    <UContainer class="max-w-2xl py-10">
        <UBreadcrumb :items="breadcrumbs" class="mb-4" />
        <UCard>
            <template #header>
                <h1 class="text-lg font-semibold">{{ title }}</h1>
                <p class="text-sm text-muted">Restantes : {{ remaining }}</p>
            </template>
            <TaskForm />
            <UAlert
                v-if="$page.props.errors.status"
                :title="$page.props.errors.status"
                color="error"
                variant="subtle"
                class="mt-4"
            />
            <ul v-if="tasks.length" class="mt-4 divide-y divide-default">
                <TaskItem v-for="task in tasks" :key="task.id" :task="task" />
            </ul>
            <p v-else class="mt-4 text-muted">Aucune tâche.</p>
        </UCard>
    </UContainer>
</template>
