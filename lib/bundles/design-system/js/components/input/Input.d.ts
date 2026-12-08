import { BaseInputProps } from './BaseInput';
/** Text-like `type` values supported by Input. Passwords use PasswordInput instead. */
export type InputType = 'email' | 'number' | 'tel' | 'text' | 'url';
/** Props for Input. */
export interface InputProps extends Omit<BaseInputProps, 'inputType' | 'trailingAction' | 'suppressNativeInvalid' | 'wrapperProps'> {
    /** Restricts input type to design-system-supported non-password text-like types. */
    type?: InputType;
}
/** Single-line text field for short free-form values such as text, email, number, tel or url. For passwords use PasswordInput, for search use SearchInput, for multi-line text use Textarea. */
export declare const Input: import('react').ForwardRefExoticComponent<InputProps & import('react').RefAttributes<HTMLInputElement>>;
