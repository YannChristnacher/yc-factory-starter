import type { InertiaForm } from '@inertiajs/vue3';
import {
    create,
    index,
    store,
} from '@/actions/App/Modules/Administration/Http/Controllers/UserController';
import type { UserFormData } from '@/modules/administration/Types/user.type';

export const userListUrl = (): string => index.url();

export const newUserUrl = (): string => create.url();

export const createUser = (form: InertiaForm<UserFormData>): void => {
    form.submit(store(), {
        onError: () => form.reset('password', 'password_confirmation'),
    });
};
