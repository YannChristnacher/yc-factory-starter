import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { PageMeta } from '@/modules/core/Types/page.type';

/** Gives the title, the subtitle and the breadcrumbs that the back sends with every page. */
export const usePageMeta = () => {
    const page = usePage<{ page: PageMeta }>();

    const title = computed(() => page.props.page.title);
    const subtitle = computed(() => page.props.page.subtitle);
    const breadcrumbs = computed(() => page.props.page.breadcrumbs);

    return { title, subtitle, breadcrumbs };
};
