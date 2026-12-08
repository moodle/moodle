import { TagContent } from "../_internal/TagContent.js";
import { memo } from "react";
import { jsx, jsxs } from "react/jsx-runtime";
import { FloatingPortal } from "@floating-ui/react";
// components/combobox/ComboboxListbox.tsx
var SCROLL_END_MARGIN = 120;
var ComboboxOptionRow = memo(function ComboboxOptionRow({ option, index, id, active, setSize, registerOption, getOptionProps, onSelect }) {
	return /* @__PURE__ */ jsx("div", {
		...getOptionProps({
			ref(node) {
				registerOption(index, node);
			},
			onClick() {
				onSelect(option);
			}
		}),
		id,
		role: "option",
		"aria-selected": active,
		"aria-setsize": setSize,
		"aria-posinset": setSize === void 0 ? void 0 : index + 1,
		"aria-disabled": option.disabled || void 0,
		className: [
			"mds-combobox__option",
			active && "mds-combobox__option--active",
			option.disabled && "mds-combobox__option--disabled"
		].filter(Boolean).join(" "),
		children: /* @__PURE__ */ jsx(TagContent, {
			content: option.label,
			username: option.username,
			email: option.email,
			institution: option.institution,
			avatar: option.avatar
		})
	});
});
var ComboboxListbox = ({ popupId, listboxId, portalRoot, setFloating, floatingStyles, direction, filtered, showListbox, activeIndex, keyboardNav, onPointerMove, total, onReachEnd, listboxLabel, listboxLabelledBy, listboxProps, getOptionProps, registerOption, optionId, onSelect, statusMessage }) => {
	const handleMouseDown = (event) => {
		event.preventDefault();
	};
	return /* @__PURE__ */ jsx(FloatingPortal, {
		root: portalRoot ?? void 0,
		children: /* @__PURE__ */ jsxs("div", {
			ref: setFloating,
			id: popupId,
			className: "mds-combobox__popup",
			dir: direction,
			style: floatingStyles,
			onMouseDown: handleMouseDown,
			children: [showListbox && /* @__PURE__ */ jsx("div", {
				...listboxProps,
				id: listboxId,
				role: "listbox",
				"aria-label": listboxLabel,
				"aria-labelledby": listboxLabelledBy,
				className: ["mds-combobox__listbox", keyboardNav && "mds-combobox__listbox--keyboard"].filter(Boolean).join(" "),
				onMouseMove: onPointerMove,
				onScroll: (event) => {
					const list = event.currentTarget;
					if (onReachEnd && list.scrollHeight - list.scrollTop - list.clientHeight < SCROLL_END_MARGIN) onReachEnd();
				},
				children: filtered.map((option, index) => /* @__PURE__ */ jsx(ComboboxOptionRow, {
					option,
					index,
					id: optionId(index),
					active: index === activeIndex,
					setSize: filtered.length < total ? total : void 0,
					registerOption,
					getOptionProps,
					onSelect
				}, option.value))
			}), statusMessage && /* @__PURE__ */ jsx("div", {
				className: "mds-combobox__status",
				children: statusMessage
			})]
		})
	});
};
export { ComboboxListbox };

//# sourceMappingURL=ComboboxListbox.js.map