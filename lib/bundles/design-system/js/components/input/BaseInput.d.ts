import { HTMLAttributes, InputHTMLAttributes, ReactElement, ReactNode, Ref } from 'react';
type IconElement = ReactElement<'i' | 'svg'>;
/** Props for BaseInput, the shared field shell behind Input, PasswordInput and SearchInput. */
export interface BaseInputProps extends InputHTMLAttributes<HTMLInputElement> {
    /** Visible label text. Must be a caller-supplied translated string. */
    label?: string;
    /**
     * Hides the label visually while keeping it as the accessible name.
     * @default false
     */
    hideLabel?: boolean;
    /**
     * Marks the field as invalid. Native constraint-validation failures also
     * mark it invalid unless `suppressNativeInvalid` is set. Ignored while the
     * field is disabled or read-only.
     * @default false
     */
    invalid?: boolean;
    /**
     * Error text shown below the field while it is invalid. Falls back to the
     * browser's validation message when omitted.
     */
    invalidFeedback?: string;
    /** Helper text shown below the field while it is not showing an error. */
    supportingText?: string;
    /** Tooltip text for an info button beside the label. Omit to hide the button. */
    infoTooltipLabel?: string;
    /**
     * Native `type` of the underlying `<input>`.
     * @default 'text'
     */
    inputType?: InputHTMLAttributes<HTMLInputElement>['type'];
    /** Icon shown at the start of the field. Must be an `<i>` or `<svg>` element. */
    startIcon?: IconElement;
    /** Control rendered at the end of the field, such as a clear or show-password button. */
    trailingAction?: ReactNode;
    /**
     * When true, native constraint-validation failures (e.g. `pattern`,
     * `required`) don't drive the invalid state — only the `invalid` prop
     * does. Lets consumers (e.g. SearchInput's "invalid only while Empty"
     * rule) gate ALL invalid sources consistently, since native validation
     * attrs pass straight through `...props` to the native `<input>` outside
     * any consumer-level gate.
     */
    suppressNativeInvalid?: boolean;
    /**
     * Attributes for the root wrapper rather than the native `<input>` (which
     * receives `...props`). Lets consumers such as SearchInput turn the root
     * into a landmark without adding an extra element around the field.
     */
    wrapperProps?: Pick<HTMLAttributes<HTMLDivElement>, 'role' | 'aria-label' | 'aria-labelledby'>;
    /**
     * Ref to the field wrapper (the bordered box around the start icon, input
     * and trailing action). Lets consumers such as Combobox anchor a floating
     * surface to the whole field rather than just the native `<input>`.
     */
    fieldWrapperRef?: Ref<HTMLDivElement>;
    /**
     * Wraps the native `<input>` inside the field wrapper, between the start
     * icon and the trailing action. Lets consumers such as Combobox render
     * chosen values as siblings of the input within one wrapping flex row.
     */
    wrapField?: (input: ReactElement) => ReactNode;
    /**
     * Overrides the native `required` attribute on the `<input>` without
     * changing the required asterisk, which follows `required`. Lets
     * consumers such as Combobox keep the field marked required visually while
     * only enforcing it natively when no value has been chosen.
     */
    inputRequired?: boolean;
}
/** Internal field shell providing the label, feedback, icon and validation behaviour shared by the input components. Use Input, PasswordInput or SearchInput rather than rendering this directly. */
export declare const BaseInput: import('react').ForwardRefExoticComponent<BaseInputProps & import('react').RefAttributes<HTMLInputElement>>;
export {};
