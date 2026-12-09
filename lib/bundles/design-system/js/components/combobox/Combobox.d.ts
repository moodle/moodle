import { Placement } from '@floating-ui/react';
import { InputHTMLAttributes } from 'react';
import { TagContentAvatar } from '../_internal/TagContent';
import { SearchInputProps } from '../input/SearchInput';
/** A single selectable row. Shapes both the listbox row and the tag it becomes. */
export interface ComboboxOption {
    /** Stable identifier submitted with the form and used as the value. */
    value: string;
    /** Name/category label. Required. Used for filtering (first) and as the tag text. */
    label: string;
    /** Username, or a course/group/site short name. Shown as a supporting line. */
    username?: string;
    /** Email address. Person-only. Divider-separated from `username`. */
    email?: string;
    /** Institution. Person-only. Shown as a second supporting line. */
    institution?: string;
    /** Leading photo/logo. Rendered `aria-hidden`; the text already names it. */
    avatar?: TagContentAvatar;
    /** Keeps the row visible but unavailable. It can't be highlighted or chosen. */
    disabled?: boolean;
}
interface ComboboxBaseProps extends Pick<SearchInputProps, 'hideLabel' | 'invalid' | 'invalidFeedback' | 'supportingText' | 'infoTooltipLabel'>, Omit<InputHTMLAttributes<HTMLInputElement>, 'value' | 'defaultValue' | 'onChange' | 'type' | 'role' | 'list' | 'children' | 'name' | 'readOnly'> {
    /** Visible label. Required — every combobox is named, even with `hideLabel`. */
    label: string;
    /**
     * Options that can be chosen. Already-chosen options are left out of the listbox.
     * With nothing typed they are listed in the order given, so pass them
     * alphabetically unless there is a clear reason not to; once the user types,
     * the filter ranks them by how well they match.
     * Long lists render a page of rows at a time as the user scrolls, so thousands
     * of options stay responsive; for server-sized sets, search on the server.
     */
    options: ComboboxOption[];
    /**
     * Full options for values that are chosen but not in `options`, so their tags
     * can still be drawn with a label. Needed when options load as the user types:
     * an edit form opens with values already chosen and `options` still empty.
     * Without it a value with no matching option submits but shows no tag.
     */
    selectedOptions?: ComboboxOption[];
    /** Controlled text typed into the field. */
    inputValue?: string;
    /**
     * Called when the typed text changes, including when it is cleared after a
     * choice or on blur. Use it to fetch options from a server as the user types.
     */
    onInputChange?: (inputValue: string) => void;
    /**
     * Replaces the built-in filter (case- and accent-insensitive; matches anywhere
     * in the label, username, email or institution; label prefix matches first,
     * then other label matches, then supporting-field matches). Pass
     * `(options) => options` when the server has already filtered the list.
     * @default built-in filter
     */
    filterOptions?: (options: ComboboxOption[], inputValue: string) => ComboboxOption[];
    /** Shows the loading message in the listbox while options are being fetched. */
    loading?: boolean;
    /**
     * Field name. Each chosen value is submitted as its own hidden input with this
     * name. With `multiple`, end the name in `[]` (e.g. `members[]`) when the form
     * is read by PHP, as Moodle's forms are, or only the last value arrives. The
     * visible text field is never submitted.
     */
    name?: string;
    /** Listbox placement relative to the field. flip() and shift() still apply. @default 'bottom-start' */
    placement?: Placement;
    /** Accessible label for the clear button shown once values are chosen. */
    clearLabel: string;
    /** Accessible label for the chevron button that opens and closes the listbox. */
    showOptionsLabel: string;
    /** Accessible label for a tag's remove button, e.g. `(name) => t('remove', { name })`. */
    removeLabel: (optionLabel: string) => string;
    /** Message shown while `loading`, e.g. "Loading results…". */
    loadingLabel: string;
    /** Message for an empty result, e.g. "No matches for 'Jsoe'. Check the spelling." */
    noResultsLabel: (inputValue: string) => string;
    /** Spoken (live region) as the result count changes, e.g. "5 results available". */
    resultsAnnouncement: (count: number) => string;
}
/** One value: `value` is the chosen option's `value`, or `null` for none. */
interface ComboboxSingleProps {
    /**
     * Allow several values. Chosen options keep the listbox open. When false,
     * choosing an option replaces the current value and closes the listbox.
     * @default false
     */
    multiple?: false;
    /** Controlled chosen value (an option `value`), or `null` for none. */
    value?: string | null;
    /** Initial chosen value when uncontrolled. */
    defaultValue?: string | null;
    /** Called with the chosen value, or `null` when it is cleared or removed. */
    onValueChange?: (value: string | null) => void;
}
/** Several values: `value` is the list of chosen option `value`s. */
interface ComboboxMultipleProps {
    /** Allow several values. Chosen options keep the listbox open. */
    multiple: true;
    /** Controlled chosen values (option `value`s). */
    value?: string[];
    /** Initial chosen values when uncontrolled. */
    defaultValue?: string[];
    /** Called with the full list of chosen values whenever it changes. */
    onValueChange?: (value: string[]) => void;
}
export type ComboboxProps = ComboboxBaseProps & (ComboboxSingleProps | ComboboxMultipleProps);
export declare const Combobox: import('react').ForwardRefExoticComponent<ComboboxProps & import('react').RefAttributes<HTMLInputElement>>;
export {};
