import type { InertiaForm } from '@inertiajs/vue3';
import { describe, expect, it, vi } from 'vite-plus/test';
import { createUser } from '@/modules/administration/Services/user.service';
import type { UserFormData } from '@/modules/administration/Types/user.type';

describe('user.service', () => {
    it('creates a user, and only clears the passwords after an error', () => {
        const submit = vi.fn();
        const reset = vi.fn();

        createUser({ submit, reset } as unknown as InertiaForm<UserFormData>);

        const [route, options] = submit.mock.calls[0];
        expect(route).toEqual({ url: '/administration/users', method: 'post' });
        expect(reset).not.toHaveBeenCalled();

        options.onError();
        expect(reset).toHaveBeenCalledExactlyOnceWith(
            'password',
            'password_confirmation',
        );
    });
});
