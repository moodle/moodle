import { activityIconCategories, activityIconNames, activityIconRegistry } from "./activityIconRegistry.js";
import { useEffect, useState } from "react";
import { jsx, jsxs } from "react/jsx-runtime";
// components/activity-icon/ActivityIcon.tsx
var iconGlob = /* #__PURE__ */ Object.assign({
	"./assets/assignment.svg": () => import("./assets/assignment.js"),
	"./assets/bigbluebutton.svg": () => import("./assets/bigbluebutton.js"),
	"./assets/book.svg": () => import("./assets/book.js"),
	"./assets/chat.svg": () => import("./assets/chat.js"),
	"./assets/choice.svg": () => import("./assets/choice.js"),
	"./assets/database.svg": () => import("./assets/database.js"),
	"./assets/external-tool.svg": () => import("./assets/external-tool.js"),
	"./assets/feedback.svg": () => import("./assets/feedback.js"),
	"./assets/file-ai.svg": () => import("./assets/file-ai.js"),
	"./assets/file-archive.svg": () => import("./assets/file-archive.js"),
	"./assets/file-audio.svg": () => import("./assets/file-audio.js"),
	"./assets/file-code.svg": () => import("./assets/file-code.js"),
	"./assets/file-database.svg": () => import("./assets/file-database.js"),
	"./assets/file-doc.svg": () => import("./assets/file-doc.js"),
	"./assets/file-draw.svg": () => import("./assets/file-draw.js"),
	"./assets/file-eps.svg": () => import("./assets/file-eps.js"),
	"./assets/file-epub.svg": () => import("./assets/file-epub.js"),
	"./assets/file-flash.svg": () => import("./assets/file-flash.js"),
	"./assets/file-folder.svg": () => import("./assets/file-folder.js"),
	"./assets/file-gif.svg": () => import("./assets/file-gif.js"),
	"./assets/file-graphic.svg": () => import("./assets/file-graphic.js"),
	"./assets/file-h5p.svg": () => import("./assets/file-h5p.js"),
	"./assets/file-image.svg": () => import("./assets/file-image.js"),
	"./assets/file-isf-flowchart.svg": () => import("./assets/file-isf-flowchart.js"),
	"./assets/file-json.svg": () => import("./assets/file-json.js"),
	"./assets/file-math.svg": () => import("./assets/file-math.js"),
	"./assets/file-moodle.svg": () => import("./assets/file-moodle.js"),
	"./assets/file-oth.svg": () => import("./assets/file-oth.js"),
	"./assets/file-pdf.svg": () => import("./assets/file-pdf.js"),
	"./assets/file-plain-text.svg": () => import("./assets/file-plain-text.js"),
	"./assets/file-ppt.svg": () => import("./assets/file-ppt.js"),
	"./assets/file-presentation.svg": () => import("./assets/file-presentation.js"),
	"./assets/file-psd.svg": () => import("./assets/file-psd.js"),
	"./assets/file-pub.svg": () => import("./assets/file-pub.js"),
	"./assets/file-source-code.svg": () => import("./assets/file-source-code.js"),
	"./assets/file-spreadsheet.svg": () => import("./assets/file-spreadsheet.js"),
	"./assets/file-text-editor.svg": () => import("./assets/file-text-editor.js"),
	"./assets/file-unknown.svg": () => import("./assets/file-unknown.js"),
	"./assets/file-video.svg": () => import("./assets/file-video.js"),
	"./assets/file-xls.svg": () => import("./assets/file-xls.js"),
	"./assets/file.svg": () => import("./assets/file.js"),
	"./assets/folder.svg": () => import("./assets/folder.js"),
	"./assets/forum.svg": () => import("./assets/forum.js"),
	"./assets/glossary.svg": () => import("./assets/glossary.js"),
	"./assets/h5p.svg": () => import("./assets/h5p.js"),
	"./assets/ims-package.svg": () => import("./assets/ims-package.js"),
	"./assets/lesson.svg": () => import("./assets/lesson.js"),
	"./assets/page.svg": () => import("./assets/page.js"),
	"./assets/quiz.svg": () => import("./assets/quiz.js"),
	"./assets/scorm-package.svg": () => import("./assets/scorm-package.js"),
	"./assets/subsection.svg": () => import("./assets/subsection.js"),
	"./assets/survey.svg": () => import("./assets/survey.js"),
	"./assets/text-and-media.svg": () => import("./assets/text-and-media.js"),
	"./assets/url.svg": () => import("./assets/url.js"),
	"./assets/wiki.svg": () => import("./assets/wiki.js"),
	"./assets/workshop.svg": () => import("./assets/workshop.js")
});
function loadIconSrc(fileName) {
	const loader = iconGlob[`./assets/${fileName}.svg`];
	if (!loader) return Promise.reject(/* @__PURE__ */ new Error(`[MDS ActivityIcon] Icon file "${fileName}.svg" not found in assets.`));
	return loader().then((mod) => mod.default);
}
var allowedContainers = [
	"none",
	"default",
	"large"
];
var allowedSizes = [
	"sm",
	"md",
	"lg",
	"xl"
];
var allowedAppearances = ["default", "muted"];
var allowedCategories = activityIconCategories;
var iconLookupFallback = "file-unknown";
var customCategoryFallback = "other";
var mutedFilterFallbackIcons = ["bigbluebutton", "h5p"];
/** Renders a Moodle activity or resource type icon (e.g. assignment, quiz, forum), looked up by `icon` key. Use for course content types; use an `<i>`/`<svg>` icon element for general UI icons. */
var ActivityIcon = ({ icon, src, category, alt = "", container, size, appearance, className, style, ...props }) => {
	const isCustom = typeof src === "string" && src !== "";
	const [failedSrc, setFailedSrc] = useState(void 0);
	const usesCustomSrc = isCustom && failedSrc !== src;
	const normalizedIcon = icon?.toLowerCase();
	const hasValidIcon = normalizedIcon !== void 0 && normalizedIcon in activityIconRegistry;
	if (!isCustom && !hasValidIcon) {
		const invalidIconMessage = `[MDS ActivityIcon] Invalid icon "${icon}". Allowed: ${activityIconNames.join(", ")}`;
		console.error(`${invalidIconMessage}. Falling back to "${iconLookupFallback}" placeholder.`);
	}
	const resolvedIcon = hasValidIcon && !isCustom ? normalizedIcon : iconLookupFallback;
	const resolvedAppearance = appearance && allowedAppearances.includes(appearance) ? appearance : "default";
	const resolvedContainer = container && allowedContainers.includes(container) ? container : "default";
	const resolvedSize = size && allowedSizes.includes(size) ? size : "md";
	const resolvedCategory = isCustom ? category && allowedCategories.includes(category) ? category : customCategoryFallback : activityIconRegistry[resolvedIcon].category;
	const [registryLoaded, setRegistryLoaded] = useState(void 0);
	useEffect(() => {
		if (usesCustomSrc) return;
		let isMounted = true;
		const { fileName } = activityIconRegistry[resolvedIcon];
		loadIconSrc(fileName).then((loadedSrc) => {
			if (isMounted) setRegistryLoaded({
				icon: resolvedIcon,
				src: loadedSrc
			});
		}).catch(() => {
			if (isMounted) setRegistryLoaded(void 0);
		});
		return () => {
			isMounted = false;
		};
	}, [resolvedIcon, usesCustomSrc]);
	const registrySrc = registryLoaded?.icon === resolvedIcon ? registryLoaded.src : void 0;
	const iconSrc = usesCustomSrc ? src : registrySrc;
	const checkAlreadyFailed = (img) => {
		if (usesCustomSrc && img?.complete && img.naturalWidth === 0) setFailedSrc(src);
	};
	const classes = [
		"mds-activity-icon",
		`mds-activity-icon--${resolvedContainer}`,
		`mds-activity-icon--size-${resolvedSize}`,
		`mds-activity-icon--category-${resolvedCategory}`
	];
	const isMuted = resolvedAppearance === "muted";
	const needsFilterFallback = usesCustomSrc || mutedFilterFallbackIcons.includes(resolvedIcon);
	if (isMuted) classes.push(needsFilterFallback ? "mds-activity-icon--muted-filter" : "mds-activity-icon--muted");
	if (usesCustomSrc) classes.push("mds-activity-icon--custom");
	if (className) classes.push(className);
	const maskStyle = isMuted && !needsFilterFallback && iconSrc ? {
		WebkitMaskImage: `url("${iconSrc}")`,
		maskImage: `url("${iconSrc}")`
	} : void 0;
	return /* @__PURE__ */ jsxs("span", {
		className: classes.join(" "),
		style,
		...props,
		children: [/* @__PURE__ */ jsx("img", {
			alt,
			className: "mds-activity-icon__asset",
			onError: usesCustomSrc ? () => setFailedSrc(src) : void 0,
			ref: checkAlreadyFailed,
			src: iconSrc
		}), maskStyle && /* @__PURE__ */ jsx("span", {
			"aria-hidden": "true",
			className: "mds-activity-icon__mask",
			style: maskStyle
		})]
	});
};
export { ActivityIcon };

//# sourceMappingURL=ActivityIcon.js.map