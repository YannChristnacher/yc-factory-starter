<script setup lang="ts">
import { home } from '@/routes';
</script>

<template>
    <!-- Disabled: this page only shows the layout, it does not log anyone in. -->
    <fieldset disabled class="space-y-4">
        <UFormField label="Adresse e-mail">
            <UInput type="email" disabled class="w-full" />
        </UFormField>
        <UFormField label="Mot de passe">
            <UInput type="password" disabled class="w-full" />
        </UFormField>
        <UButton label="Se connecter" disabled block />
    </fieldset>
    <ULink :to="home.url()" class="mt-6 block text-center text-sm text-primary">
        Retour à l’accueil
    </ULink>
</template>
