import { reactive } from 'vue';
import { IButtonType } from '@/modules/_exemple/Types/button.type';
import { ColorType } from '@/modules/_exemple/Types/color.type';

export const IndexStore = reactive({
    button: {
        label: 'Mon button',
        color: ColorType.RED,
    } as IButtonType,
});
