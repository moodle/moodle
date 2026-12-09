import { forwardRef } from "react";
import { jsx } from "react/jsx-runtime";
// components/favourite-button/FavouriteButton.tsx
/** Icon toggle button for marking or unmarking an item as a favourite, exposing its state through `aria-pressed`. For other actions use Button. */
var FavouriteButton = forwardRef(function FavouriteButton({ selected = false, className, "aria-label": ariaLabel, ...props }, ref) {
	const classes = [
		"mds-favourite-button",
		selected ? "mds-favourite-button--selected" : null,
		className
	].filter(Boolean).join(" ");
	return /* @__PURE__ */ jsx("button", {
		ref,
		className: classes,
		type: "button",
		"aria-label": ariaLabel,
		"aria-pressed": selected,
		...props,
		children: /* @__PURE__ */ jsx("span", {
			className: "mds-favourite-button__icon",
			"aria-hidden": "true"
		})
	});
});
export { FavouriteButton };

//# sourceMappingURL=FavouriteButton.js.map