import type { InertiaForm } from '@inertiajs/vue3';
import { store as storeLogin } from '@/actions/App/Modules/Auth/Http/Controllers/LoginController';
import type { LoginFormData } from '@/modules/auth/Types/auth.type';

export const login = (form: InertiaForm<LoginFormData>): void => {
    form.submit(storeLogin(), {
        onFinish: () => form.reset('password'),
    });
};
