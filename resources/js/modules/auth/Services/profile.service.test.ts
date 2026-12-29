import type { InertiaForm } from '@inertiajs/vue3';
import { describe, expect, it, vi } from 'vite-plus/test';
import { updateProfile } from '@/modules/auth/Services/profile.service';
import type { Profile } from '@/modules/auth/Types/profile.type';

describe('profile.service', () => {
    it('saves the profile', () => {
        const submit = vi.fn();

        updateProfile({ submit } as unknown as InertiaForm<Profile>);

        expect(submit).toHaveBeenCalledExactlyOnceWith({
            url: '/profile',
            method: 'put',
        });
    });
});
