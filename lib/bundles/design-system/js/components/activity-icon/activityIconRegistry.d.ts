export declare const activityIconCategories: readonly ["assessment", "collaboration", "communication", "interactive", "other", "resource"];
export type ActivityIconCategory = (typeof activityIconCategories)[number];
export interface ActivityIconRegistryEntry {
    fileName: string;
    category: ActivityIconCategory;
}
export declare const activityIconRegistry: Record<string, ActivityIconRegistryEntry>;
export type ActivityIconName = keyof typeof activityIconRegistry;
export declare const activityIconNames: string[];
