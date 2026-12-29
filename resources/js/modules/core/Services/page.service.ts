import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { PageMeta } from '@/modules/core/Types/page.type';

/** Gives the title and the subtitle that the back sends with every page. */
export const usePageMeta = () => {
    const page = usePage<{ page: PageMeta }>();

    const title = computed(() => page.props.page.title);
    const subtitle = computed(() => page.props.page.subtitle);

    return { title, subtitle };
};
