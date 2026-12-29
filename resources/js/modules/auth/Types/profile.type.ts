/** Mirrors App\Modules\Auth\Http\Resources\ProfileResource. */
export interface Profile {
    first_name: string;
    last_name: string;
    email: string;
}

export interface ProfileProps {
    profile: Profile;
}
