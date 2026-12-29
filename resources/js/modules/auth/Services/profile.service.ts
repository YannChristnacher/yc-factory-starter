import type { InertiaForm } from '@inertiajs/vue3';
import { update } from '@/actions/App/Modules/Auth/Http/Controllers/ProfileController';
import type { Profile } from '@/modules/auth/Types/profile.type';

export const updateProfile = (form: InertiaForm<Profile>): void => {
    form.submit(update());
};
