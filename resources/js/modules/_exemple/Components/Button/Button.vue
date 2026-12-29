<script setup lang="ts">
import { getButton } from '@/modules/_exemple/Services/button.service';
import { Button } from '@/modules/_exemple/Components/Button/button';

const button = getButton();
const { onClick } = Button();
</script>

<template>
    <div class="exemple_button">
        <button @click="onClick">
            {{ button.label }} - {{ button.color }}
        </button>
    </div>
</template>

<style scoped></style>
