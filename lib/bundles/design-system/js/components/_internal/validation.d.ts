import { RefObject } from 'react';
/**
 * Starts recording submit attempts (submit button clicks, Enter in a field)
 * for the document the control is rendered in. Call it in every form control
 * that cancels `invalid`, with a ref to any element the control always renders.
 * Listeners are added once per document and kept for the page's lifetime.
 */
export declare const useSubmitAttemptTracking: (ref: RefObject<Element | null>) => void;
/**
 * Call from a cancelled `invalid` handler. During a submit attempt, focuses
 * the form's first invalid control, as the browser would have, whichever
 * component it belongs to. Does nothing outside a submit attempt.
 *
 * Returns the control focus moved to, or null when focus didn't move (no
 * submit attempt, or the first invalid control already had focus). Callers
 * use it to tell whether the screen reader is about to announce the control.
 */
export declare const focusFirstInvalidOnSubmit: (control: {
    form: HTMLFormElement | null;
}) => HTMLElement | null;
