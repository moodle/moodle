import { FieldInfoButton } from "../_internal/FieldInfoButton.js";
import { mergeRefs } from "../_internal/mergeRefs.js";
import { focusFirstInvalidOnSubmit, useSubmitAttemptTracking } from "../_internal/validation.js";
import { forwardRef, useCallback, useEffect, useId, useLayoutEffect, useRef, useState } from "react";
import { jsx, jsxs } from "react/jsx-runtime";
// components/select/Select.tsx
var isOptionGroup = (option) => "options" in option && Array.isArray(option.options);
var renderOption = (option) => /* @__PURE__ */ jsx("option", {
	value: option.value,
	disabled: option.disabled,
	lang: option.lang,
	children: option.label
}, option.value);
var Select = forwardRef(function Select({ options, label, hideLabel = false, invalid = false, invalidFeedback, supportingText, infoTooltipLabel, className, id: idProp, required, disabled, onBlur, onFocus, onPointerDown, onInvalid, onChange, "aria-label": ariaLabelProp, "aria-describedby": ariaDescribedByProp, ...rest }, ref) {
	const { multiple, size, ...selectProps } = rest;
	const selectRef = useRef(null);
	const setRefs = useCallback(mergeRefs(ref, selectRef), [ref]);
	useSubmitAttemptTracking(selectRef);
	const generatedId = useId();
	const id = idProp ?? generatedId;
	const hasVisibleLabel = !hideLabel;
	const ariaLabel = hideLabel ? ariaLabelProp ?? label : void 0;
	const [nativeMessage, setNativeMessage] = useState(void 0);
	const [errorReadOnFocus, setErrorReadOnFocus] = useState(void 0);
	const effectiveInvalid = (invalid || !!nativeMessage) && !disabled;
	const errorText = invalidFeedback ?? nativeMessage;
	const showInvalidFeedback = effectiveInvalid && !!errorText;
	const footerText = showInvalidFeedback ? errorText : supportingText;
	const feedbackId = footerText ? `${id}-feedback` : void 0;
	if (!showInvalidFeedback && errorReadOnFocus !== void 0) setErrorReadOnFocus(void 0);
	const liveText = showInvalidFeedback && errorText !== errorReadOnFocus ? errorText : "";
	const describedBy = [ariaDescribedByProp, feedbackId].filter((entry) => Boolean(entry && entry.trim().length > 0)).join(" ") || void 0;
	const isPointerDownRef = useRef(false);
	const [isPointerFocus, setIsPointerFocus] = useState(false);
	const handlePointerDown = (event) => {
		isPointerDownRef.current = true;
		onPointerDown?.(event);
	};
	const handleFocus = (event) => {
		setIsPointerFocus(isPointerDownRef.current);
		isPointerDownRef.current = false;
		onFocus?.(event);
	};
	const handleBlur = (event) => {
		isPointerDownRef.current = false;
		setIsPointerFocus(false);
		onBlur?.(event);
	};
	const handleInvalid = (event) => {
		event.preventDefault();
		const message = event.currentTarget.validationMessage;
		setNativeMessage(message);
		if (focusFirstInvalidOnSubmit(event.currentTarget) === event.currentTarget) setErrorReadOnFocus(invalidFeedback ?? message);
		onInvalid?.(event);
	};
	const controlledValue = selectProps.value;
	useLayoutEffect(() => {
		if (selectRef.current?.validity.valid) setNativeMessage(void 0);
	}, [controlledValue]);
	useEffect(() => {
		const form = selectRef.current?.form;
		if (!form) return;
		let timeout;
		const handleReset = (event) => {
			clearTimeout(timeout);
			timeout = setTimeout(() => {
				if (!event.defaultPrevented) setNativeMessage(void 0);
			});
		};
		form.addEventListener("reset", handleReset);
		return () => {
			form.removeEventListener("reset", handleReset);
			clearTimeout(timeout);
		};
	}, [selectProps.form]);
	const handleChange = (event) => {
		if (nativeMessage && event.currentTarget.checkValidity()) setNativeMessage(void 0);
		onChange?.(event);
	};
	const wrapperClasses = ["mds-select"];
	if (className) wrapperClasses.push(className);
	const fieldClasses = ["mds-select-field", "form-select"];
	if (effectiveInvalid) fieldClasses.push("is-invalid");
	if (isPointerFocus) fieldClasses.push("mds-select-field--pointer-focus");
	return /* @__PURE__ */ jsxs("div", {
		className: wrapperClasses.join(" "),
		children: [
			hasVisibleLabel && /* @__PURE__ */ jsxs("div", {
				className: "mds-select-label-row",
				children: [/* @__PURE__ */ jsxs("label", {
					className: "mds-select-label form-label",
					htmlFor: id,
					children: [/* @__PURE__ */ jsx("span", {
						className: "mds-select-label-text",
						children: label
					}), required && /* @__PURE__ */ jsx("span", {
						className: "mds-select-required",
						"aria-hidden": "true",
						children: "*"
					})]
				}), infoTooltipLabel && /* @__PURE__ */ jsx(FieldInfoButton, { label: infoTooltipLabel })]
			}),
			/* @__PURE__ */ jsxs("div", {
				className: "mds-select-field-wrapper",
				children: [/* @__PURE__ */ jsx("select", {
					ref: setRefs,
					id,
					className: fieldClasses.join(" "),
					required,
					disabled,
					"aria-invalid": effectiveInvalid ? true : void 0,
					"aria-label": ariaLabel,
					"aria-describedby": describedBy,
					onPointerDown: handlePointerDown,
					onFocus: handleFocus,
					onBlur: handleBlur,
					onInvalid: handleInvalid,
					onChange: handleChange,
					...selectProps,
					children: options.map((option) => isOptionGroup(option) ? /* @__PURE__ */ jsx("optgroup", {
						label: option.label,
						disabled: option.disabled,
						children: option.options.map(renderOption)
					}, `group-${option.label}`) : renderOption(option))
				}), /* @__PURE__ */ jsxs("span", {
					className: "mds-select-icons",
					"aria-hidden": "true",
					children: [effectiveInvalid && /* @__PURE__ */ jsx("i", { className: "mds-select-invalid-icon fa-solid fa-circle-exclamation" }), /* @__PURE__ */ jsx("span", { className: "mds-select-chevron" })]
				})]
			}),
			footerText && /* @__PURE__ */ jsx("div", {
				id: feedbackId,
				className: showInvalidFeedback ? "mds-select-invalid-feedback" : "mds-select-supporting-text",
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
Select.displayName = "Select";
export { Select };

//# sourceMappingURL=Select.js.map