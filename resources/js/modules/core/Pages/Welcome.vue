<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { usePageMeta } from '@/modules/core/Services/page.service';

const { title } = usePageMeta();
</script>

<template>
    <Head :title="title" />
    <UContainer class="py-10">
        <h1 class="text-2xl font-semibold">{{ $page.props.name }}</h1>
    </UContainer>
</template>
