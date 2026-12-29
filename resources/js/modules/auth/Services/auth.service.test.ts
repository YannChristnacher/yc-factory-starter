import type { InertiaForm } from '@inertiajs/vue3';
import { describe, expect, it, vi } from 'vite-plus/test';
import { login, resetPassword } from '@/modules/auth/Services/auth.service';
import type {
    LoginFormData,
    ResetPasswordFormData,
} from '@/modules/auth/Types/auth.type';

describe('auth.service', () => {
    it('logs in, then clears the password only', () => {
        const submit = vi.fn();
        const reset = vi.fn();

        login({ submit, reset } as unknown as InertiaForm<LoginFormData>);

        const [route, options] = submit.mock.calls[0];
        expect(route).toEqual({ url: '/auth/login', method: 'post' });
        expect(reset).not.toHaveBeenCalled();

        options.onFinish();
        expect(reset).toHaveBeenCalledExactlyOnceWith('password');
    });

    it('changes the password, then clears both password fields', () => {
        const submit = vi.fn();
        const reset = vi.fn();

        resetPassword({
            submit,
            reset,
        } as unknown as InertiaForm<ResetPasswordFormData>);

        const [route, options] = submit.mock.calls[0];
        expect(route).toEqual({ url: '/auth/reset-password', method: 'post' });

        options.onFinish();
        expect(reset).toHaveBeenCalledExactlyOnceWith(
            'password',
            'password_confirmation',
        );
    });
});
