import { useForm } from '@inertiajs/vue3';
import {
    createUser,
    userListUrl,
} from '@/modules/administration/Services/user.service';
import type {
    UserFormData,
    UserFormProps,
} from '@/modules/administration/Types/user.type';

export const useUserForm = ({ initial }: UserFormProps) => {
    const form = useForm<UserFormData>({
        ...initial,
        password: '',
        password_confirmation: '',
    });

    const onSubmit = () => createUser(form);

    return { form, onSubmit, cancelUrl: userListUrl() };
};
