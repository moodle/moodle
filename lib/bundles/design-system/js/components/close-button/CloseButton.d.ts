import { ButtonHTMLAttributes } from 'react';
/** Props for CloseButton. */
export interface CloseButtonProps extends Omit<ButtonHTMLAttributes<HTMLButtonElement>, 'type'> {
    /**
     * Accessible name announced by screen readers for the close button control.
     * Must be a translated string provided by the caller.
     */
    'aria-label': string;
    /**
     * Visual size variant for the close icon button.
     * Invalid values fall back to the default `md` size at runtime.
     */
    size?: string;
}
/** Icon-only button that dismisses or removes the thing it belongs to, such as an Alert or Tag. For general actions use Button. */
export declare const CloseButton: ({ "aria-label": ariaLabel, size, className, ...props }: CloseButtonProps) => import('react').JSX.Element;
