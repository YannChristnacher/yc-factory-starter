import type { InertiaForm } from '@inertiajs/vue3';
import {
    create,
    edit,
    index,
    store,
    update,
} from '@/actions/App/Modules/Administration/Http/Controllers/UserController';
import type {
    UserFormData,
    UserRow,
} from '@/modules/administration/Types/user.type';

export const userListUrl = (): string => index.url();

export const newUserUrl = (): string => create.url();

export const editUserUrl = (user: UserRow): string => edit.url(user.id);

const clearPasswords = (form: InertiaForm<UserFormData>) => ({
    onError: () => form.reset('password', 'password_confirmation'),
});

export const createUser = (form: InertiaForm<UserFormData>): void => {
    form.submit(store(), clearPasswords(form));
};

export const updateUser = (
    form: InertiaForm<UserFormData>,
    id: number,
): void => {
    form.submit(update(id), clearPasswords(form));
};
