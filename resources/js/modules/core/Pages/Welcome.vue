<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Accueil" />
    <UContainer class="py-10">
        <h1 class="text-2xl font-semibold">{{ $page.props.name }}</h1>
    </UContainer>
</template>
