import { Placement, useInteractions } from '@floating-ui/react';
import { CSSProperties, ForwardedRef, RefCallback, RefObject } from 'react';
import { ComboboxOption } from './Combobox';
/** Rows rendered at first, and added each time the list is scrolled to its end. */
export declare const COMBOBOX_RENDER_PAGE = 100;
type ValueInput = string | string[] | null | undefined;
interface UseComboboxValuesOptions {
    multiple: boolean;
    value: ValueInput;
    defaultValue: ValueInput;
    /** Receives `string[]` with `multiple`, otherwise `string | null`. */
    onValueChange: ((value: string[]) => void) | ((value: string | null) => void) | undefined;
    options: ComboboxOption[];
    selectedOptions: ComboboxOption[] | undefined;
}
/**
 * Chosen values. Internally always a list; a single-select field holds at most
 * one, and its public value is that item or `null`.
 */
export declare const useComboboxValues: ({ multiple, value, defaultValue, onValueChange, options, selectedOptions, }: UseComboboxValuesOptions) => {
    values: string[];
    chosen: ComboboxOption[];
    choose: (option: ComboboxOption) => void;
    remove: (optionValue: string) => void;
    clear: () => void;
};
type Interactions = ReturnType<typeof useInteractions>;
interface ComboboxPopup {
    inputRef: RefObject<HTMLInputElement | null>;
    /** Records an option row's element so keyboard navigation can reach it. */
    registerOption: (index: number, node: HTMLElement | null) => void;
    setFieldRef: (node: HTMLDivElement | null) => void;
    /** The dialog the field sits in, or null. The listbox is portaled into it. */
    portalRoot: HTMLElement | null;
    setInputRef: RefCallback<HTMLInputElement> | null;
    setFloating: (node: HTMLElement | null) => void;
    floatingStyles: CSSProperties;
    direction: 'ltr' | 'rtl';
    getReferenceProps: Interactions['getReferenceProps'];
    getListboxProps: Interactions['getFloatingProps'];
    getOptionProps: Interactions['getItemProps'];
}
interface UseComboboxPopupOptions {
    expanded: boolean;
    onOpenChange: (open: boolean) => void;
    placement: Placement;
    activeIndex: number | null;
    onNavigate: (index: number | null) => void;
    disabledIndices: number[];
    /** How many rows are rendered, so navigation never lands on one that isn't. */
    optionCount: number;
    /** The consumer's ref to the native input. */
    forwardedRef: ForwardedRef<HTMLInputElement>;
}
/**
 * The listbox's position, dismissal and keyboard navigation (Floating UI), plus
 * the refs they share. The listbox is positioned and sized against the whole field
 * box while interaction props (keyboard, ARIA) attach to the native <input>.
 */
export declare const useComboboxPopup: ({ expanded, onOpenChange, placement, activeIndex, onNavigate, disabledIndices, optionCount, forwardedRef, }: UseComboboxPopupOptions) => ComboboxPopup;
/**
 * Long lists render in pages: the first COMBOBOX_RENDER_PAGE rows, then another
 * page each time the user scrolls or arrows near the end. The limit starts over
 * whenever `resetKey` changes (the listbox opens or closes, or the text changes).
 * Short lists are unaffected.
 */
export declare const useComboboxRenderLimit: (resetKey: string) => {
    renderLimit: number;
    grow: () => void;
};
export {};
