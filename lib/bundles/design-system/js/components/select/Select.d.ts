import { SelectHTMLAttributes } from 'react';
/** A single choice, rendered as a native `<option>`. */
export interface SelectOption {
    /** Submitted form value. Use `''` for an instructional default option
     *  (e.g. "Select a country") so a `required` Select fails native validation
     *  until a real choice is made. */
    value: string;
    /** Pre-translated, plain-text option label. Native `<option>` elements
     *  cannot render icons, markup, or a second line. */
    label: string;
    /** Prevents this option from being chosen. It stays visible in the list. */
    disabled?: boolean;
    /** BCP 47 language tag, set when the label is in a different language
     *  from the page (e.g. a language picker listing "Deutsch", "日本語") so
     *  screen readers switch pronunciation. Required for WCAG 3.1.2
     *  Language of Parts. */
    lang?: string;
}
/** A labelled group of options, rendered as a native `<optgroup>`. */
export interface SelectOptionGroup {
    /** Pre-translated group heading, rendered as a native `<optgroup>` label. */
    label: string;
    /** Options in the group. Groups cannot be nested. */
    options: SelectOption[];
    /** Prevents every option in the group from being chosen. */
    disabled?: boolean;
}
/** Props for `Select`, a single-choice native `<select>` field. */
export interface SelectProps extends Omit<SelectHTMLAttributes<HTMLSelectElement>, 'children' | 'multiple' | 'size'> {
    /** Options, each a `SelectOption` (`<option>`) or a `SelectOptionGroup`
     *  (`<optgroup>`), rendered inside the native `<select>`. Select is
     *  single-choice only — multi-select belongs to Combobox. */
    options: (SelectOption | SelectOptionGroup)[];
    /** Visible label text. When hideLabel is true this also serves as the
     *  aria-label fallback if no explicit aria-label prop is provided. */
    label?: string;
    /** When true, the visible label is hidden. The select is still labelled
     *  accessibly via aria-label (prop) → label (prop) in that order. */
    hideLabel?: boolean;
    /** Marks the field as invalid: danger border, trailing icon, aria-invalid.
     *  Has no effect when disabled — Figma doesn't define disabled + invalid. */
    invalid?: boolean;
    /** Pre-translated error message shown below the field while invalid.
     *  Replaces supportingText while shown. */
    invalidFeedback?: string;
    /** Pre-translated helper text shown below the field. */
    supportingText?: string;
    /** Pre-translated label for the info button beside the visible label. */
    infoTooltipLabel?: string;
}
export declare const Select: import('react').ForwardRefExoticComponent<SelectProps & import('react').RefAttributes<HTMLSelectElement>>;
