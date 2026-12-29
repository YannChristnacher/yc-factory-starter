import {
    editUserUrl,
    newUserUrl,
} from '@/modules/administration/Services/user.service';
import {
    formatDate,
    formatDateTime,
} from '@/modules/core/Services/date.service';
import type { DataTableColumn } from '@/modules/core/Types/dataTable.type';

const columns: DataTableColumn[] = [
    { key: 'name', label: 'Nom' },
    { key: 'email', label: 'Adresse email' },
    { key: 'role', label: 'Rôle' },
    { key: 'last_login_at', label: 'Dernière connexion' },
    { key: 'created_at', label: 'Créé le' },
    { key: 'actions', label: 'Actions' },
];

export const useUserTable = () => {
    const lastLogin = (date: string | null) =>
        date ? formatDateTime(date) : 'Jamais';

    const createdAt = (date: string | null) => (date ? formatDate(date) : '');

    return {
        columns,
        lastLogin,
        createdAt,
        createUrl: newUserUrl(),
        editUserUrl,
    };
};
