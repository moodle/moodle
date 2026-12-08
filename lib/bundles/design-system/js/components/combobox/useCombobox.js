import { useCallback, useLayoutEffect, useMemo, useRef, useState } from "react";
import { autoUpdate, flip, offset, shift, size, useDismiss, useFloating, useInteractions, useListNavigation, useMergeRefs } from "@floating-ui/react";
var POPUP_OFFSET = 4;
var DIALOG_SELECTOR = "dialog, [role=\"dialog\"], [role=\"alertdialog\"], .modal";
var toValues = (value) => {
	if (value === void 0) return void 0;
	if (value === null) return [];
	return Array.isArray(value) ? value : [value];
};
/**
* Chosen values. Internally always a list; a single-select field holds at most
* one, and its public value is that item or `null`.
*/
var useComboboxValues = ({ multiple, value, defaultValue, onValueChange, options, selectedOptions }) => {
	const [uncontrolledValues, setUncontrolledValues] = useState(() => toValues(defaultValue) ?? []);
	const values = useMemo(() => toValues(value), [value]) ?? uncontrolledValues;
	const [chosenCache, setChosenCache] = useState({});
	const chosen = useMemo(() => {
		const byValue = new Map([...selectedOptions ?? [], ...options].map((option) => [option.value, option]));
		return values.flatMap((v) => {
			const option = chosenCache[v] ?? byValue.get(v);
			return option ? [option] : [];
		});
	}, [
		options,
		selectedOptions,
		values,
		chosenCache
	]);
	const commit = (next) => {
		setUncontrolledValues(next);
		if (multiple) onValueChange?.(next);
		else onValueChange?.(next[0] ?? null);
	};
	const choose = (option) => {
		setChosenCache((cache) => ({
			...Object.fromEntries(Object.entries(cache).filter(([key]) => values.includes(key))),
			[option.value]: option
		}));
		commit(multiple ? [...values, option.value] : [option.value]);
	};
	const remove = (optionValue) => commit(values.filter((v) => v !== optionValue));
	const clear = () => commit([]);
	return {
		values,
		chosen,
		choose,
		remove,
		clear
	};
};
/**
* The listbox's position, dismissal and keyboard navigation (Floating UI), plus
* the refs they share. The listbox is positioned and sized against the whole field
* box while interaction props (keyboard, ARIA) attach to the native <input>.
*/
var useComboboxPopup = ({ expanded, onOpenChange, placement, activeIndex, onNavigate, disabledIndices, optionCount, forwardedRef }) => {
	const inputRef = useRef(null);
	const fieldRef = useRef(null);
	const listRef = useRef([]);
	const { refs, floatingStyles, context } = useFloating({
		open: expanded,
		onOpenChange,
		placement,
		middleware: [
			offset(POPUP_OFFSET),
			flip(),
			shift({ padding: 8 }),
			size({
				padding: 8,
				apply({ rects, elements, availableHeight }) {
					Object.assign(elements.floating.style, {
						inlineSize: `${rects.reference.width}px`,
						maxBlockSize: `${availableHeight}px`
					});
				}
			})
		],
		whileElementsMounted: autoUpdate
	});
	const { setReference, setFloating, setPositionReference } = refs;
	const [portalRoot, setPortalRoot] = useState(null);
	const setFieldRef = useCallback((node) => {
		fieldRef.current = node;
		setPositionReference(node);
		if (node) setPortalRoot(node.closest(DIALOG_SELECTOR));
	}, [setPositionReference]);
	const setInputRef = useMergeRefs([
		setReference,
		inputRef,
		forwardedRef
	]);
	const registerOption = useCallback((index, node) => {
		listRef.current[index] = node;
	}, []);
	useLayoutEffect(() => {
		listRef.current.length = optionCount;
	}, [optionCount]);
	const dismiss = useDismiss(context, { outsidePress: (event) => !fieldRef.current?.contains(event.target) });
	const listNavigation = useListNavigation(context, {
		listRef,
		activeIndex,
		onNavigate,
		virtual: true,
		loop: false,
		disabledIndices
	});
	const { getReferenceProps, getFloatingProps, getItemProps } = useInteractions([dismiss, listNavigation]);
	const [direction, setDirection] = useState("ltr");
	useLayoutEffect(() => {
		if (!expanded || !fieldRef.current) return;
		setDirection(getComputedStyle(fieldRef.current).direction === "rtl" ? "rtl" : "ltr");
	}, [expanded]);
	return {
		inputRef,
		registerOption,
		setFieldRef,
		portalRoot,
		setInputRef,
		setFloating,
		floatingStyles,
		direction,
		getReferenceProps,
		getListboxProps: getFloatingProps,
		getOptionProps: getItemProps
	};
};
/**
* Long lists render in pages: the first COMBOBOX_RENDER_PAGE rows, then another
* page each time the user scrolls or arrows near the end. The limit starts over
* whenever `resetKey` changes (the listbox opens or closes, or the text changes).
* Short lists are unaffected.
*/
var useComboboxRenderLimit = (resetKey) => {
	const [state, setState] = useState({
		key: resetKey,
		limit: 100
	});
	let limit = state.limit;
	if (state.key !== resetKey) {
		limit = 100;
		setState({
			key: resetKey,
			limit
		});
	}
	const grow = useCallback(() => setState((current) => ({
		...current,
		limit: current.limit + 100
	})), []);
	return {
		renderLimit: limit,
		grow
	};
};
export { useComboboxPopup, useComboboxRenderLimit, useComboboxValues };

//# sourceMappingURL=useCombobox.js.map