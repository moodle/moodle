import { ReactNode } from 'react';
import { BaseInputProps } from './BaseInput';
/** Props for SearchInput. */
export interface SearchInputProps extends Omit<BaseInputProps, 'inputType' | 'startIcon' | 'type' | 'readOnly' | 'suppressNativeInvalid' | 'wrapperProps'> {
    /** Accessible label for the button that clears the field's current value. */
    clearLabel: string;
    /**
     * Hides the leading magnifying-glass icon. Only for composites such as
     * Combobox, where the icon is dropped once the field holds chosen values.
     */
    hideSearchIcon?: boolean;
    /**
     * Renders the field's root as a `role="search"` landmark, named by the
     * field's accessible name (`aria-labelledby`, `label`, or `aria-label`
     * when the label is hidden). Give each landmark on a page a unique name
     * so they can be told apart. Use for a page- or site-level search. Leave off for
     * filters inside a table, toolbar, or panel, and when the consumer already
     * wraps the field in `<search>` or `<form role="search">`, so the page
     * doesn't collect redundant or nested landmarks.
     * @default false
     */
    landmark?: boolean;
    /**
     * Called with the field's current value `debounceMs` after the user stops
     * typing — use this (not `onChange`) to trigger the actual search/filter
     * request so instant search doesn't fire on every keystroke. Fires
     * immediately, bypassing the debounce, when the value is cleared.
     */
    onDebouncedChange?: (value: string) => void;
    /**
     * Debounce interval, in milliseconds, for `onDebouncedChange`.
     * @default 300
     */
    debounceMs?: number;
    /**
     * Extra control rendered after the clear button, at the end of the field
     * (e.g. Combobox's open/close chevron).
     */
    trailingAction?: ReactNode;
    /**
     * Overrides when the clear button is shown. By default it shows while the
     * field has text. Pass `true` to keep it available when the field text is
     * empty but the consumer holds other cleared-with-it state (e.g. Combobox's
     * chosen values), or `false` to hide it. Never shown while `disabled`.
     */
    showClear?: boolean;
    /**
     * Called after the clear button is activated and the field text has been
     * cleared. Lets a consumer reset any state it holds alongside the text.
     */
    onClear?: () => void;
    /**
     * When true, a key that the consumer's `onKeyDown` marked handled with
     * `event.preventDefault()` is not also handled by SearchInput (no Escape
     * clear, no Enter block). Off by default, so existing callers that call
     * `preventDefault()` for their own reasons keep today's behaviour.
     * @default false
     */
    respectDefaultPrevented?: boolean;
}
/** Search field with a clear button and optional debounced change callback. Use for filtering or searching content; use Input for other short text. */
export declare const SearchInput: import('react').ForwardRefExoticComponent<SearchInputProps & import('react').RefAttributes<HTMLInputElement>>;
