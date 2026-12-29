import type { BadgeProps } from '@nuxt/ui';
import type { DataTable } from '@/modules/core/Types/dataTable.type';

/** Mirrors App\Modules\Administration\Http\Resources\UserRowResource. */
export interface UserRow {
    id: number;
    name: string;
    email: string;
    role: { label: string; color: BadgeProps['color'] } | null;
    last_login_at: string | null;
    created_at: string | null;
    can: {
        update: boolean;
        delete: boolean;
    };
}

export interface UserTableProps {
    users: DataTable<UserRow>;
}
