import { usePage } from '@inertiajs/vue3';
import type { DropdownMenuItem } from '@nuxt/ui';
import { computed } from 'vue';
import type { SharedProps } from '@/modules/core/Types/shared.type';

export const useUserMenu = () => {
    const page = usePage<SharedProps>();
    const label = computed(() => page.props.auth.user?.name ?? 'Mon compte');

    // Disabled until the profile page and the logout exist.
    const items: DropdownMenuItem[] = [
        { label: 'Profil', icon: 'i-lucide-user-round', disabled: true },
        { label: 'Déconnexion', icon: 'i-lucide-log-out', disabled: true },
    ];

    return { label, items };
};
