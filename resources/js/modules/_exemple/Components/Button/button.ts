import {
    getButton,
    setButton,
} from '@/modules/_exemple/Services/button.service';
import { ColorType } from '@/modules/_exemple/Types/color.type';

export const Button = () => {
    const onClick = () => {
        let button = getButton();
        if (button.color == ColorType.RED) {
            button.color = ColorType.GREEN;
        } else {
            button.color = ColorType.RED;
        }

        setButton(button);
    };

    return { onClick };
};
