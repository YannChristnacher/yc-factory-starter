import { beforeEach, describe, expect, it, vi } from 'vite-plus/test';
import { reactive } from 'vue';
import { usePageMeta } from '@/modules/core/Services/page.service';
import type { PageMeta } from '@/modules/core/Types/page.type';

const usePage = vi.hoisted(() => vi.fn());

vi.mock('@inertiajs/vue3', () => ({ usePage }));

const visitPage = (meta: PageMeta) => {
    const page = reactive({ props: { page: meta } });
    usePage.mockReturnValue(page);

    return page;
};

describe('page.service', () => {
    beforeEach(() => {
        vi.clearAllMocks();
    });

    it('gives the title and the subtitle of the page', () => {
        visitPage({ title: 'Title', subtitle: 'Subtitle' });

        const { title, subtitle } = usePageMeta();

        expect(title.value).toBe('Title');
        expect(subtitle.value).toBe('Subtitle');
    });

    it('gives a null subtitle when the page has none', () => {
        visitPage({ title: 'Title', subtitle: null });

        expect(usePageMeta().subtitle.value).toBeNull();
    });

    it('follows the navigation', () => {
        const page = visitPage({ title: 'First', subtitle: 'Subtitle' });
        const { title, subtitle } = usePageMeta();
        expect(title.value).toBe('First');

        page.props = { page: { title: 'Second', subtitle: null } };

        expect(title.value).toBe('Second');
        expect(subtitle.value).toBeNull();
    });
});
