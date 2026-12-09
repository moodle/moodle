import { HTMLAttributes } from 'react';
import { ActivityIconCategory, ActivityIconName } from './activityIconRegistry';
export type { ActivityIconCategory };
/** Container style around an ActivityIcon: `none`, `default` or `large`. */
export type ActivityIconContainer = 'none' | 'default' | 'large';
/** Size of an ActivityIcon: `sm`, `md`, `lg` or `xl`. */
export type ActivityIconSize = 'sm' | 'md' | 'lg' | 'xl';
/** Colour treatment of an ActivityIcon: `default` or `muted`. */
export type ActivityIconAppearance = 'default' | 'muted';
/** Props for ActivityIcon. */
export interface ActivityIconProps extends HTMLAttributes<HTMLSpanElement> {
    /**
     * Activity/resource icon key used to resolve the SVG asset from the registry.
     * Required unless `src` is provided.
     */
    icon?: ActivityIconName;
    /**
     * URL of a custom image, for activities that bring their own artwork (for
     * example an LTI tool or third-party plugin icon). It renders in the same
     * container, size and radius as registry icons and takes precedence over
     * `icon`. The image is inset to match the built-in glyphs and fitted with
     * `object-fit: contain`, so non-square artwork is not distorted. If it fails
     * to load, the generic fallback glyph is shown instead.
     */
    src?: string;
    /**
     * Category tint for the container behind a custom `src` image. Ignored for
     * registry icons, which take their category from the registry.
     * @default 'other'
     */
    category?: ActivityIconCategory;
    /**
     * Accessible text for the rendered image. Use an empty string for decorative
     * icons, which is the right choice for a custom `src` image when the activity
     * type is already conveyed in text beside it.
     */
    alt?: string;
    /**
     * Visual container style around the icon.
     */
    container?: ActivityIconContainer;
    /**
     * Icon size token.
     */
    size?: ActivityIconSize;
    /**
     * Colour treatment. `muted` replaces the category colours with the muted
     * tokens, for hidden or unavailable activities. Third-party brand icons
     * (e.g. BigBlueButton, H5P) and custom `src` images can't be recoloured, so
     * they are desaturated instead. The icon remains in the
     * accessibility tree, so convey the hidden state to assistive technology
     * separately.
     */
    appearance?: ActivityIconAppearance;
}
/** Renders a Moodle activity or resource type icon (e.g. assignment, quiz, forum), looked up by `icon` key. Use for course content types; use an `<i>`/`<svg>` icon element for general UI icons. */
export declare const ActivityIcon: ({ icon, src, category, alt, container, size, appearance, className, style, ...props }: ActivityIconProps) => import('react').JSX.Element;
