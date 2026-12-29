import type { InertiaForm } from '@inertiajs/vue3';
import { describe, expect, it, vi } from 'vite-plus/test';
import {
    createUser,
    updateUser,
} from '@/modules/administration/Services/user.service';
import type { UserFormData } from '@/modules/administration/Types/user.type';

describe('user.service', () => {
    it.each([
        {
            action: 'creates',
            send: createUser,
            route: { url: '/administration/users', method: 'post' },
        },
        {
            action: 'updates',
            send: (form: InertiaForm<UserFormData>) => updateUser(form, 7),
            route: { url: '/administration/users/7', method: 'put' },
        },
    ])(
        '$action a user, and only clears the passwords after an error',
        (test) => {
            const submit = vi.fn();
            const reset = vi.fn();

            test.send({
                submit,
                reset,
            } as unknown as InertiaForm<UserFormData>);

            const [route, options] = submit.mock.calls[0];
            expect(route).toEqual(test.route);
            expect(reset).not.toHaveBeenCalled();

            options.onError();
            expect(reset).toHaveBeenCalledExactlyOnceWith(
                'password',
                'password_confirmation',
            );
        },
    );
});
