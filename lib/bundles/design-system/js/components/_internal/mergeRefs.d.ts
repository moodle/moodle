import { Ref } from 'react';
/** Merges a ref a component needs internally with whatever ref the consumer
 *  forwarded in, so both receive the same DOM node. */
export declare function mergeRefs<T>(...refs: Array<Ref<T> | undefined>): (node: T | null) => void;
