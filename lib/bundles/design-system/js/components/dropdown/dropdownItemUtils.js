import { isValidElement } from "react";
// components/dropdown/dropdownItemUtils.ts
var isIconElement = (el) => isValidElement(el) && (el.type === "i" || el.type === "svg");
export { isIconElement };

//# sourceMappingURL=dropdownItemUtils.js.map