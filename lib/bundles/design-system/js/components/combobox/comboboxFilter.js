// components/combobox/comboboxFilter.ts
var FOLDED_LETTERS = {
	ø: "o",
	ł: "l",
	đ: "d",
	ð: "d",
	ħ: "h",
	ı: "i",
	ß: "ss",
	æ: "ae",
	œ: "oe",
	þ: "th"
};
var DECORATIVE_MARKS = /([\p{Script=Latin}\p{Script=Greek}\p{Script=Cyrillic}\p{Script=Arabic}\p{Script=Hebrew}])\p{M}+/gu;
var normalise = (text) => text.toLowerCase().normalize("NFD").replace(DECORATIVE_MARKS, "$1").normalize("NFC").replace(/[øłđðħıßæœþ]/g, (letter) => FOLDED_LETTERS[letter]);
var foldedTexts = /* @__PURE__ */ new WeakMap();
var foldedText = (option) => {
	let folded = foldedTexts.get(option);
	if (folded === void 0) {
		folded = {
			label: normalise(option.label),
			supporting: [
				option.username,
				option.email,
				option.institution
			].filter((text) => Boolean(text)).map(normalise)
		};
		foldedTexts.set(option, folded);
	}
	return folded;
};
var matchRank = (option, query) => {
	const { label, supporting } = foldedText(option);
	const at = label.indexOf(query);
	if (at === 0) return 0;
	if (at > 0) return 1;
	return supporting.some((text) => text.includes(query)) ? 2 : -1;
};
/**
* Case- and accent-insensitive, matches anywhere in the label, username, email
* or institution. Ranked: label starts with the query, label contains it, a
* supporting field contains it; ties keep the caller's order. An empty query
* returns the options unchanged.
*/
var defaultFilterOptions = (options, inputValue) => {
	const query = normalise(inputValue.trim());
	if (!query) return options;
	const ranked = [];
	options.forEach((option, index) => {
		const rank = matchRank(option, query);
		if (rank >= 0) ranked.push({
			option,
			rank,
			index
		});
	});
	return ranked.sort((a, b) => a.rank - b.rank || a.index - b.index).map(({ option }) => option);
};
export { defaultFilterOptions };

//# sourceMappingURL=comboboxFilter.js.map