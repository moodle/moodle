import { AnchorHTMLAttributes } from 'react';
/** Props for NavPill. */
export interface NavPillProps extends Omit<AnchorHTMLAttributes<HTMLAnchorElement>, 'href' | 'aria-current' | 'aria-disabled' | 'role'> {
    /**
     * Visible label text. Must be a caller-supplied translated string.
     */
    label: string;
    /**
     * Whether this pill is currently the active/selected navigation item.
     * Controls the active-indicator dot and selected visual styles.
     */
    selected?: boolean;
    /**
     * Destination URL for the navigation pill.
     */
    href: string;
    /**
     * Marks the anchor as non-interactive while preserving anchor semantics.
     */
    disabled?: boolean;
}
/** Pill-shaped navigation link that shows whether it is the current destination. Use for primary or sectional navigation; use Link for in-content links. */
export declare const NavPill: import('react').ForwardRefExoticComponent<NavPillProps & import('react').RefAttributes<HTMLAnchorElement>>;
