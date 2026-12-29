<script setup lang="ts">
import ResetPasswordForm from '@/modules/auth/Components/ResetPasswordForm/ResetPasswordForm.vue';
import type { ResetPasswordProps } from '@/modules/auth/Types/auth.type';

defineProps<ResetPasswordProps>();
</script>

<template>
    <ResetPasswordForm :token="token" :email="email" />
</template>
