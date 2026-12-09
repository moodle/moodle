import { useInteractions } from '@floating-ui/react';
import { CSSProperties, HTMLAttributes } from 'react';
import { ComboboxOption } from './Combobox';
type GetOptionProps = ReturnType<typeof useInteractions>['getItemProps'];
export interface ComboboxListboxProps {
    popupId: string;
    listboxId: string;
    /** Where to portal the listbox: the field's dialog, or the page body when null. */
    portalRoot: HTMLElement | null;
    setFloating: (node: HTMLElement | null) => void;
    floatingStyles: CSSProperties;
    direction: 'ltr' | 'rtl';
    /** Options to list. The listbox is omitted when `showListbox` is false. */
    filtered: ComboboxOption[];
    showListbox: boolean;
    activeIndex: number | null;
    /** Whether the highlight last moved by keyboard, which draws the focus ring. */
    keyboardNav: boolean;
    /** Called when the pointer moves over the list, ending keyboard navigation. */
    onPointerMove: () => void;
    /** Total options when `filtered` is only the first page of a longer list. */
    total: number;
    /** Called when the list is scrolled near its end, to render the next page. */
    onReachEnd: (() => void) | undefined;
    listboxLabel: string | undefined;
    listboxLabelledBy: string | undefined;
    listboxProps: HTMLAttributes<HTMLDivElement>;
    getOptionProps: GetOptionProps;
    registerOption: (index: number, node: HTMLElement | null) => void;
    optionId: (index: number) => string;
    onSelect: (option: ComboboxOption) => void;
    /** The loading or no-results message, shown below any rows. */
    statusMessage: string | undefined;
}
export declare const ComboboxListbox: ({ popupId, listboxId, portalRoot, setFloating, floatingStyles, direction, filtered, showListbox, activeIndex, keyboardNav, onPointerMove, total, onReachEnd, listboxLabel, listboxLabelledBy, listboxProps, getOptionProps, registerOption, optionId, onSelect, statusMessage, }: ComboboxListboxProps) => import('react').JSX.Element;
export {};
