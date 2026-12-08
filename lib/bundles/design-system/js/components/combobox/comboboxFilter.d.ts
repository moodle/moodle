import { ComboboxOption } from './Combobox';
/**
 * Case- and accent-insensitive, matches anywhere in the label, username, email
 * or institution. Ranked: label starts with the query, label contains it, a
 * supporting field contains it; ties keep the caller's order. An empty query
 * returns the options unchanged.
 */
export declare const defaultFilterOptions: (options: ComboboxOption[], inputValue: string) => ComboboxOption[];
