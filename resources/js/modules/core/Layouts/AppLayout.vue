<script setup lang="ts">
import { fr } from '@nuxt/ui/locale';
import AppSidebar from '@/modules/core/Components/AppSidebar/AppSidebar.vue';
</script>

<template>
    <UApp :locale="fr">
        <!-- Outside Nuxt, the default "cookie" storage does not save anything. -->
        <UDashboardGroup storage="local" unit="rem">
            <AppSidebar />
            <div class="flex min-w-0 flex-1 flex-col">
                <header
                    class="flex h-(--ui-header-height) shrink-0 items-center border-b border-default px-4 lg:hidden"
                >
                    <UDashboardSidebarToggle />
                </header>
                <!-- The page scrolls here, so Inertia must reset this element between pages. -->
                <main class="flex-1 overflow-y-auto" scroll-region>
                    <slot />
                </main>
            </div>
        </UDashboardGroup>
    </UApp>
</template>
