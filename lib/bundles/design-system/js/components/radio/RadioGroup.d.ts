import { ChangeEvent, FocusEventHandler, HTMLAttributes, Ref } from 'react';
export type RadioGroupOrientation = 'vertical' | 'horizontal';
export interface RadioGroupOption {
    /** Value submitted with the form when this option is selected. */
    value: string;
    /** Pre-translated visible label for the option. */
    label: string;
    /**
     * Disables this option only. It stays visible, arrow keys skip it, and it
     * isn't submitted with the form even when selected. Explain why it's
     * unavailable in the group's `supportingText`. To disable every option, use
     * the group's `disabled` instead.
     */
    disabled?: boolean;
}
/**
 * `aria-label`, `aria-labelledby`, and `aria-describedby` apply to the inner
 * `radiogroup` element. `aria-label` and `aria-labelledby` only take effect
 * when `hideLabel` is true; otherwise the visible label names the group and
 * they are ignored. `className`, `ref`, and every other attribute apply to
 * the root wrapper.
 */
export interface RadioGroupProps extends Omit<HTMLAttributes<HTMLDivElement>, 'onChange' | 'defaultValue'> {
    /** Pre-translated group label (the question). Also the accessible name fallback when hideLabel is true. */
    label?: string;
    /** Hides the visible label row (label, required marker, info button). Supply aria-label, aria-labelledby, or label so the group keeps an accessible name. */
    hideLabel?: boolean;
    /** The options to render, each as a Radio. Use 2 to 5 options. */
    options: RadioGroupOption[];
    /** Shared name for every radio input. Generated when omitted. */
    name?: string;
    /** Selected value (controlled). Pair with onChange. */
    value?: string;
    /** Initially selected value (uncontrolled). */
    defaultValue?: string;
    /**
     * Called with the newly selected value when the selection changes.
     *
     * The value comes first, so React Hook Form's `register()` (which expects an
     * event) isn't supported. Use `Controller` instead:
     * `<RadioGroup value={field.value} onChange={field.onChange} onBlur={field.onBlur} inputRef={field.ref} />`.
     */
    onChange?: (value: string, event: ChangeEvent<HTMLInputElement>) => void;
    /** Called when focus leaves the group. Moving between radios, or from the info button to a radio, doesn't count. */
    onBlur?: FocusEventHandler<HTMLDivElement>;
    /** Ref to the first enabled radio input, for programmatic focus (for example a form library focusing the field on error). `ref` targets the root wrapper. */
    inputRef?: Ref<HTMLInputElement>;
    /** Layout of the options. Defaults to 'vertical'. Horizontal does not wrap: it switches to vertical by itself when the options don't fit on one line. Use it only for a few short labels. */
    orientation?: RadioGroupOrientation;
    /** Marks the group as required: shows the asterisk and enables native required validation on the radios. */
    required?: boolean;
    /** Disables every radio and mutes the supporting text. Takes precedence over invalid. */
    disabled?: boolean;
    /**
     * Marks every radio invalid and turns the supporting text to the danger colour.
     *
     * Fully controlled: the group stays invalid until the caller sets `invalid`
     * to false, so the error on screen always matches the form's state. Clear it
     * in `onChange` (form libraries that re-validate on change, like React Hook
     * Form after a failed submit, do this for you). Only the native `required`
     * error clears by itself once an option is selected.
     */
    invalid?: boolean;
    /**
     * Pre-translated error message shown in place of supportingText while invalid.
     *
     * Also shown when native required validation fails, in place of the
     * browser's message (which follows the browser's language, not the user's).
     * Pass it whenever `required` is set, even while `invalid` is false.
     */
    invalidFeedback?: string;
    /** Pre-translated guidance shown below the options. */
    supportingText?: string;
    /** Pre-translated accessible name for the info button. Include the field label so the button is identifiable out of context (for example, "More information about Delivery method"). The button is rendered only when this is set. */
    infoTooltipLabel?: string;
}
export declare const RadioGroup: import('react').ForwardRefExoticComponent<RadioGroupProps & import('react').RefAttributes<HTMLDivElement>>;
