// components/_internal/mergeRefs.ts
/** Merges a ref a component needs internally with whatever ref the consumer
*  forwarded in, so both receive the same DOM node. */
function mergeRefs(...refs) {
	return (node) => {
		for (const ref of refs) if (typeof ref === "function") ref(node);
		else if (ref) ref.current = node;
	};
}
export { mergeRefs };

//# sourceMappingURL=mergeRefs.js.map