import { BaseInput } from "./BaseInput.js";
import { forwardRef } from "react";
import { jsx } from "react/jsx-runtime";
// components/input/Input.tsx
var allowedTypes = [
	"email",
	"number",
	"tel",
	"text",
	"url"
];
/** Single-line text field for short free-form values such as text, email, number, tel or url. For passwords use PasswordInput, for search use SearchInput, for multi-line text use Textarea. */
var Input = forwardRef(function Input({ type, ...props }, ref) {
	const resolvedType = type && allowedTypes.includes(type) ? type : "text";
	return /* @__PURE__ */ jsx(BaseInput, {
		ref,
		inputType: resolvedType,
		...props
	});
});
Input.displayName = "Input";
export { Input };

//# sourceMappingURL=Input.js.map