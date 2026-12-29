import { IButtonType } from '@/modules/_exemple/Types/button.type';
import { IndexStore } from '@/modules/_exemple/Stores/index.store';

export const getButton = (): IButtonType => {
    return IndexStore.button;
};

export const setButton = (button: IButtonType): IButtonType => {
    IndexStore.button = button;

    return IndexStore.button;
};
