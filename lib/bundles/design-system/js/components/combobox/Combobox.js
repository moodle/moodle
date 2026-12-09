import { SearchInput } from "../input/SearchInput.js";
import { Tag } from "../tag/Tag.js";
import { defaultFilterOptions } from "./comboboxFilter.js";
import { ComboboxListbox } from "./ComboboxListbox.js";
import { useComboboxPopup, useComboboxRenderLimit, useComboboxValues } from "./useCombobox.js";
import { forwardRef, useCallback, useId, useLayoutEffect, useMemo, useRef, useState } from "react";
import { Fragment, jsx, jsxs } from "react/jsx-runtime";
// components/combobox/Combobox.tsx
var ARROW_GROW_MARGIN = 5;
var Combobox = forwardRef(function Combobox({ label, options, selectedOptions, multiple = false, value: valueProp, defaultValue, onValueChange, inputValue: inputValueProp, onInputChange, filterOptions = defaultFilterOptions, loading = false, name, placement = "bottom-start", clearLabel, showOptionsLabel, removeLabel, loadingLabel, noResultsLabel, resultsAnnouncement, className, id: idProp, disabled, required, onKeyDown, onBlur, ...props }, ref) {
	const generatedId = useId();
	const id = idProp ?? generatedId;
	const listboxId = `${id}-listbox`;
	const popupId = `${id}-popup`;
	const optionId = (index) => `${id}-option-${index}`;
	const { values, chosen, choose, remove, clear } = useComboboxValues({
		multiple,
		value: valueProp,
		defaultValue,
		onValueChange,
		options,
		selectedOptions
	});
	const [uncontrolledInput, setUncontrolledInput] = useState("");
	const inputValue = inputValueProp ?? uncontrolledInput;
	const [open, setOpen] = useState(false);
	const [activeIndex, setActiveIndex] = useState(null);
	const [keyboardNav, setKeyboardNav] = useState(false);
	const selectedSet = useMemo(() => new Set(values), [values]);
	const filtered = useMemo(() => filterOptions(options.filter((option) => !selectedSet.has(option.value)), inputValue), [
		filterOptions,
		options,
		selectedSet,
		inputValue
	]);
	const disabledIndices = useMemo(() => filtered.flatMap((option, i) => option.disabled ? [i] : []), [filtered]);
	const hasQuery = inputValue.trim() !== "";
	const hasContent = filtered.length > 0 || loading || hasQuery;
	const expanded = open && !disabled && hasContent;
	const showListbox = expanded && filtered.length > 0;
	const controlsId = expanded ? showListbox ? listboxId : popupId : void 0;
	const { renderLimit, grow } = useComboboxRenderLimit(`${expanded}\u0000${inputValue}`);
	const rendered = useMemo(() => filtered.length > renderLimit ? filtered.slice(0, renderLimit) : filtered, [filtered, renderLimit]);
	const hasMoreRows = rendered.length < filtered.length;
	const { inputRef, registerOption, setFieldRef, portalRoot, setInputRef, setFloating, floatingStyles, direction, getReferenceProps, getListboxProps, getOptionProps } = useComboboxPopup({
		expanded,
		onOpenChange: setOpen,
		placement,
		activeIndex,
		onNavigate: setActiveIndex,
		disabledIndices,
		optionCount: rendered.length,
		forwardedRef: ref
	});
	const setInputValue = (next) => {
		setUncontrolledInput(next);
		onInputChange?.(next);
	};
	const select = (option) => {
		if (option.disabled) return;
		choose(option);
		setInputValue("");
		setActiveIndex(null);
		if (!multiple) setOpen(false);
		inputRef.current?.focus();
	};
	const selectRef = useRef(select);
	useLayoutEffect(() => {
		selectRef.current = select;
	});
	const handleSelect = useCallback((option) => selectRef.current(option), []);
	const handleTagKeyDown = (event, optionValue) => {
		if (disabled) return;
		if (event.key === "Backspace" || event.key === "Delete") {
			event.preventDefault();
			handleRemove(optionValue);
		}
	};
	const handleRemove = (optionValue, event) => {
		remove(optionValue);
		focusInput(event);
	};
	const handleClear = () => {
		clear();
		setActiveIndex(null);
		setOpen(false);
	};
	const focusInput = (event) => {
		const input = inputRef.current;
		if (!input) return;
		if (event && event.detail !== 0) input.dispatchEvent(new PointerEvent("pointerdown", { bubbles: true }));
		input.focus();
	};
	const toggleListbox = (event) => {
		setOpen(!expanded);
		focusInput(event);
	};
	const handleChange = (event) => {
		setInputValue(event.currentTarget.value);
		setActiveIndex(null);
		setOpen(true);
	};
	const handleKeyDown = (event) => {
		const handledBefore = event.defaultPrevented;
		onKeyDown?.(event);
		if (event.key === "ArrowDown" || event.key === "ArrowUp") {
			setKeyboardNav(true);
			if (event.key === "ArrowDown" && hasMoreRows && (activeIndex ?? -1) + 1 >= rendered.length - ARROW_GROW_MARGIN) grow();
			return;
		}
		if (!handledBefore && event.defaultPrevented) return;
		if (event.key === "Enter" && expanded && activeIndex !== null) {
			const option = filtered[activeIndex];
			if (option) {
				event.preventDefault();
				select(option);
			}
		} else if (event.key === "Backspace" && inputValue === "" && chosen.length > 0 && !disabled) handleRemove(chosen[chosen.length - 1].value);
		else if (event.key === "Escape") {
			if (expanded) {
				event.preventDefault();
				setOpen(false);
				setActiveIndex(null);
			} else if (inputValue) {
				event.preventDefault();
				setInputValue("");
			}
		}
	};
	const handleBlur = (event) => {
		onBlur?.(event);
		if (document.activeElement === event.currentTarget) return;
		setOpen(false);
		setActiveIndex(null);
		if (inputValue) setInputValue("");
	};
	const handleFieldMouseDown = (event) => {
		if (event.target === event.currentTarget && !disabled) {
			event.preventDefault();
			focusInput({ detail: 1 });
			return;
		}
		if (event.target instanceof Element && event.target.closest(".mds-tag__remove")) event.preventDefault();
	};
	const listboxLabelledBy = props["aria-labelledby"];
	const listboxLabel = listboxLabelledBy ? void 0 : props["aria-label"] ?? label;
	const statusMessage = loading ? loadingLabel : filtered.length === 0 ? noResultsLabel(inputValue) : void 0;
	const liveMessage = !expanded ? "" : statusMessage ?? resultsAnnouncement(filtered.length);
	const classes = ["mds-combobox"];
	if (className) classes.push(className);
	const trailingAction = values.length === 0 && inputValue === "" && /* @__PURE__ */ jsx("button", {
		type: "button",
		className: "mds-combobox__action mds-combobox__chevron",
		"aria-label": showOptionsLabel,
		"aria-expanded": expanded,
		"aria-controls": controlsId,
		disabled,
		onMouseDown: (event) => event.preventDefault(),
		onClick: toggleListbox,
		children: /* @__PURE__ */ jsx("i", {
			className: "fa-solid fa-chevron-down",
			"aria-hidden": "true"
		})
	});
	const referenceProps = getReferenceProps({
		role: "combobox",
		"aria-autocomplete": "list",
		"aria-haspopup": "listbox",
		"aria-expanded": expanded,
		"aria-controls": controlsId,
		autoComplete: "off",
		value: inputValue,
		onChange: handleChange,
		onKeyDown: handleKeyDown,
		onBlur: handleBlur
	});
	return /* @__PURE__ */ jsxs(Fragment, { children: [/* @__PURE__ */ jsx(SearchInput, {
		ref: setInputRef,
		fieldWrapperRef: setFieldRef,
		id,
		label,
		className: classes.join(" "),
		disabled,
		required,
		inputRequired: required && values.length === 0,
		clearLabel,
		showClear: values.length > 0 ? true : void 0,
		onClear: handleClear,
		respectDefaultPrevented: true,
		trailingAction: trailingAction || void 0,
		hideSearchIcon: values.length > 0,
		wrapField: (input) => /* @__PURE__ */ jsxs("div", {
			role: "presentation",
			className: "mds-combobox__field",
			onMouseDown: handleFieldMouseDown,
			children: [
				chosen.map((option) => /* @__PURE__ */ jsx(Tag, {
					type: "removable",
					content: option.label,
					username: option.username,
					email: option.email,
					institution: option.institution,
					avatar: option.avatar,
					disabled,
					removeLabel: removeLabel(option.label),
					onRemove: (event) => handleRemove(option.value, event),
					onKeyDown: (event) => handleTagKeyDown(event, option.value)
				}, option.value)),
				input,
				name && values.map((v) => /* @__PURE__ */ jsx("input", {
					type: "hidden",
					name,
					value: v,
					disabled
				}, v)),
				/* @__PURE__ */ jsx("span", {
					className: "mds-combobox__live",
					role: "status",
					children: liveMessage
				})
			]
		}),
		...props,
		...referenceProps,
		"aria-activedescendant": showListbox && activeIndex !== null ? optionId(activeIndex) : void 0
	}), expanded && /* @__PURE__ */ jsx(ComboboxListbox, {
		popupId,
		listboxId,
		portalRoot,
		setFloating,
		floatingStyles,
		direction,
		filtered: rendered,
		total: filtered.length,
		onReachEnd: hasMoreRows ? grow : void 0,
		showListbox,
		activeIndex,
		keyboardNav,
		onPointerMove: () => {
			if (keyboardNav) setKeyboardNav(false);
		},
		listboxLabel,
		listboxLabelledBy,
		listboxProps: getListboxProps(),
		getOptionProps,
		registerOption,
		optionId,
		onSelect: handleSelect,
		statusMessage
	})] });
});
Combobox.displayName = "Combobox";
export { Combobox };

//# sourceMappingURL=Combobox.js.map