import { useEffect } from "react";
// components/_internal/validation.ts
var submitAttemptForm = null;
var trackedDocuments = /* @__PURE__ */ new WeakSet();
var isElement = (target) => target?.nodeType === Node.ELEMENT_NODE;
var isInput = (target) => isElement(target) && target.localName === "input";
var isSubmitter = (element) => element?.localName === "button" && element.type === "submit" || isInput(element) && (element.type === "submit" || element.type === "image");
var handleClick = (event) => {
	const submitter = isElement(event.target) ? event.target.closest("button, input") : null;
	if (!isSubmitter(submitter) || !submitter.form) return;
	const form = submitter.form;
	submitAttemptForm = form;
	setTimeout(() => {
		if (submitAttemptForm === form) submitAttemptForm = null;
	}, 0);
};
var handleKeyDown = (event) => {
	if (event.key === "Enter" && isInput(event.target) && event.target.form) submitAttemptForm = event.target.form;
};
var handleKeyUp = () => {
	submitAttemptForm = null;
};
/**
* Starts recording submit attempts (submit button clicks, Enter in a field)
* for the document the control is rendered in. Call it in every form control
* that cancels `invalid`, with a ref to any element the control always renders.
* Listeners are added once per document and kept for the page's lifetime.
*/
var useSubmitAttemptTracking = (ref) => {
	useEffect(() => {
		const ownerDocument = ref.current?.ownerDocument;
		if (!ownerDocument || trackedDocuments.has(ownerDocument)) return;
		trackedDocuments.add(ownerDocument);
		ownerDocument.addEventListener("click", handleClick, true);
		ownerDocument.addEventListener("keydown", handleKeyDown, true);
		ownerDocument.addEventListener("keyup", handleKeyUp, true);
	}, [ref]);
};
var isInvalidControl = (element) => element.willValidate && !element.validity.valid;
/**
* Call from a cancelled `invalid` handler. During a submit attempt, focuses
* the form's first invalid control, as the browser would have, whichever
* component it belongs to. Does nothing outside a submit attempt.
*
* Returns the control focus moved to, or null when focus didn't move (no
* submit attempt, or the first invalid control already had focus). Callers
* use it to tell whether the screen reader is about to announce the control.
*/
var focusFirstInvalidOnSubmit = (control) => {
	const form = control.form;
	if (!form || form !== submitAttemptForm) return null;
	submitAttemptForm = null;
	const firstInvalid = Array.from(form.elements).find(isInvalidControl);
	if (!firstInvalid) return null;
	const ownerDocument = form.ownerDocument;
	const previouslyFocused = ownerDocument.activeElement;
	firstInvalid.focus();
	return previouslyFocused !== firstInvalid && ownerDocument.activeElement === firstInvalid ? firstInvalid : null;
};
export { focusFirstInvalidOnSubmit, useSubmitAttemptTracking };

//# sourceMappingURL=validation.js.map