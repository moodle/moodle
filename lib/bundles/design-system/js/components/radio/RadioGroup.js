import { FieldInfoButton } from "../_internal/FieldInfoButton.js";
import { focusFirstInvalidOnSubmit, useSubmitAttemptTracking } from "../_internal/validation.js";
import { Radio } from "./Radio.js";
import { forwardRef, useCallback, useEffect, useId, useLayoutEffect, useRef, useState } from "react";
import { jsx, jsxs } from "react/jsx-runtime";
// components/radio/RadioGroup.tsx
var allowedOrientations = ["vertical", "horizontal"];
var isOnOneLine = (element) => {
	const { firstElementChild: first, lastElementChild: last } = element;
	if (!first || !last || first === last) return true;
	return Math.abs(last.getBoundingClientRect().top - first.getBoundingClientRect().top) < .5;
};
function useFitsOnOneLine(enabled, contentKey) {
	const ref = useRef(null);
	const [measured, setMeasured] = useState({
		key: contentKey,
		fits: true
	});
	const fits = !enabled || measured.key !== contentKey || measured.fits;
	const setFits = useCallback((nextFits) => setMeasured((previous) => previous.key === contentKey && previous.fits === nextFits ? previous : {
		key: contentKey,
		fits: nextFits
	}), [contentKey]);
	const fitsRef = useRef(fits);
	useLayoutEffect(() => {
		fitsRef.current = fits;
	}, [fits]);
	useLayoutEffect(() => {
		if (enabled && fits && ref.current) setFits(isOnOneLine(ref.current));
	}, [
		enabled,
		fits,
		setFits
	]);
	useEffect(() => {
		const element = ref.current;
		if (!enabled || !element || typeof ResizeObserver === "undefined") return;
		const widths = /* @__PURE__ */ new WeakMap();
		const observer = new ResizeObserver((entries) => {
			let widthChanged = false;
			for (const { target, contentRect } of entries) {
				if (widths.get(target) !== contentRect.width) widthChanged = true;
				widths.set(target, contentRect.width);
			}
			if (!widthChanged) return;
			setFits(fitsRef.current ? isOnOneLine(element) : true);
		});
		for (let node = element; node; node = node.parentElement) observer.observe(node);
		for (const option of Array.from(element.children)) observer.observe(option);
		return () => observer.disconnect();
	}, [enabled, setFits]);
	return [ref, fits];
}
var RadioGroup = forwardRef(function RadioGroup({ label, hideLabel = false, options, name: nameProp, value, defaultValue, onChange, onBlur, onPointerDown, inputRef, orientation, required, disabled = false, invalid = false, invalidFeedback, supportingText, infoTooltipLabel, className, id: idProp, "aria-label": ariaLabelProp, "aria-labelledby": ariaLabelledByProp, "aria-describedby": ariaDescribedByProp, ...props }, ref) {
	const generatedId = useId();
	const id = idProp ?? generatedId;
	const name = nameProp ?? `${id}-name`;
	const labelId = `${id}-label`;
	const [nativeMessage, setNativeMessage] = useState(void 0);
	const [errorReadOnFocus, setErrorReadOnFocus] = useState(void 0);
	const resolvedOrientation = orientation && allowedOrientations.includes(orientation) ? orientation : "vertical";
	const [optionsRef, fitsOnOneLine] = useFitsOnOneLine(resolvedOrientation === "horizontal", options.map((option) => `${option.value}\u0000${option.label}`).join(""));
	useSubmitAttemptTracking(optionsRef);
	const layoutOrientation = fitsOnOneLine ? resolvedOrientation : "vertical";
	const effectiveInvalid = (invalid || !!nativeMessage) && !disabled;
	const errorText = invalidFeedback ?? nativeMessage;
	const showInvalidFeedback = effectiveInvalid && !!errorText;
	const footerText = showInvalidFeedback ? errorText : supportingText;
	const feedbackId = footerText ? `${id}-feedback` : void 0;
	if (!showInvalidFeedback && errorReadOnFocus !== void 0) setErrorReadOnFocus(void 0);
	const liveText = showInvalidFeedback && errorText !== errorReadOnFocus ? errorText : "";
	const describedBy = [ariaDescribedByProp, feedbackId].filter(Boolean).join(" ") || void 0;
	const groupLabelledBy = hideLabel ? ariaLabelledByProp : labelId;
	const isControlled = value !== void 0;
	const inputRefIndex = Math.max(0, options.findIndex((option) => !option.disabled));
	const handleChange = (event) => {
		if (nativeMessage) setNativeMessage(void 0);
		onChange?.(event.target.value, event);
	};
	const handleInvalid = (event) => {
		event.preventDefault();
		const message = event.currentTarget.validationMessage;
		setNativeMessage(message);
		const focused = focusFirstInvalidOnSubmit(event.currentTarget);
		if (focused && optionsRef.current?.contains(focused)) setErrorReadOnFocus(invalidFeedback ?? message);
	};
	const pressingOptionRef = useRef(false);
	const handlePointerDown = (event) => {
		onPointerDown?.(event);
		if (!optionsRef.current?.contains(event.target)) return;
		pressingOptionRef.current = true;
		const ownerDocument = event.currentTarget.ownerDocument;
		const release = () => {
			pressingOptionRef.current = false;
			ownerDocument.removeEventListener("pointerup", release, true);
			ownerDocument.removeEventListener("pointercancel", release, true);
		};
		ownerDocument.addEventListener("pointerup", release, true);
		ownerDocument.addEventListener("pointercancel", release, true);
	};
	const handleBlur = (event) => {
		if (event.currentTarget.contains(event.relatedTarget)) return;
		if (event.relatedTarget === null && pressingOptionRef.current) return;
		onBlur?.(event);
	};
	const classes = ["mds-radio-group"];
	if (className) classes.push(className);
	const footerClasses = ["mds-radio-group-supporting-text"];
	if (effectiveInvalid) footerClasses.push("mds-radio-group-supporting-text--invalid");
	if (disabled) footerClasses.push("mds-radio-group-supporting-text--disabled");
	return /* @__PURE__ */ jsxs("div", {
		ref,
		id,
		className: classes.join(" "),
		onBlur: handleBlur,
		onPointerDown: handlePointerDown,
		...props,
		children: [
			!hideLabel && /* @__PURE__ */ jsxs("div", {
				className: "mds-radio-group-label-row",
				children: [/* @__PURE__ */ jsxs("span", {
					id: labelId,
					className: "mds-radio-group-label",
					children: [/* @__PURE__ */ jsx("span", {
						className: "mds-radio-group-label-text",
						children: label
					}), required && /* @__PURE__ */ jsx("span", {
						className: "mds-radio-group-required",
						"aria-hidden": "true",
						children: "*"
					})]
				}), infoTooltipLabel && /* @__PURE__ */ jsx(FieldInfoButton, { label: infoTooltipLabel })]
			}),
			/* @__PURE__ */ jsx("div", {
				ref: optionsRef,
				role: "radiogroup",
				className: `mds-radio-group-options mds-radio-group-options--${layoutOrientation}`,
				"aria-labelledby": groupLabelledBy,
				"aria-label": groupLabelledBy ? void 0 : ariaLabelProp ?? label,
				"aria-describedby": describedBy,
				"aria-required": required ? true : void 0,
				"aria-disabled": disabled ? true : void 0,
				children: options.map((option, index) => /* @__PURE__ */ jsx(Radio, {
					ref: index === inputRefIndex ? inputRef : void 0,
					name,
					value: option.value,
					label: option.label,
					required,
					disabled: disabled || option.disabled,
					invalid: effectiveInvalid,
					...isControlled ? { checked: option.value === value } : { defaultChecked: option.value === defaultValue },
					"aria-describedby": showInvalidFeedback ? feedbackId : void 0,
					onChange: handleChange,
					onInvalid: handleInvalid
				}, option.value))
			}),
			footerText && /* @__PURE__ */ jsx("div", {
				id: feedbackId,
				className: footerClasses.join(" "),
				children: footerText
			}),
			/* @__PURE__ */ jsx("span", {
				className: "visually-hidden",
				"aria-live": "polite",
				"aria-atomic": "true",
				children: liveText
			})
		]
	});
});
RadioGroup.displayName = "RadioGroup";
export { RadioGroup };

//# sourceMappingURL=RadioGroup.js.map