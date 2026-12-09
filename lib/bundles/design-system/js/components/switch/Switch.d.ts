import { InputHTMLAttributes } from 'react';
/** Thumb icon set for a Switch: `enable`, `visibility` or `lock`. */
export type SwitchVariant = 'enable' | 'visibility' | 'lock';
/** Side of the switch the label appears on: `start` or `end`. */
export type SwitchLabelSide = 'end' | 'start';
/** Props for Switch. */
export interface SwitchProps extends Omit<InputHTMLAttributes<HTMLInputElement>, 'type'> {
    /** Visible label text. When hideLabel is true this also serves as the aria-label fallback
     *  if no explicit aria-label prop is provided. */
    label?: string;
    /** When true, hides the visible label text while preserving an accessible name on the input. */
    hideLabel?: boolean;
    /** Semantic variant that controls the thumb icon set. */
    variant?: SwitchVariant;
    /** Places the label after (end) or before (start) the switch indicator. */
    labelSide?: SwitchLabelSide;
}
/** Toggle for an on/off setting that takes effect immediately. For choices submitted with a form use Checkbox. */
export declare const Switch: import('react').ForwardRefExoticComponent<SwitchProps & import('react').RefAttributes<HTMLInputElement>>;
