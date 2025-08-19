import {toTypedSchema} from "@vee-validate/zod";
import * as z from "zod"

const REQUIRED_MESSAGE = "This field is required";

export const signUpForm = toTypedSchema(z.object({
    email: z
        .string({
            message: REQUIRED_MESSAGE,
        })
        .min(1, {
            message: REQUIRED_MESSAGE,
        })
        .email({
            message: "Wrong email format",
        }),
    username: z
        .string({
            message: REQUIRED_MESSAGE,
        })
        .min(1, {
            message: REQUIRED_MESSAGE,
        }),
    password: z
        .string({
            message: REQUIRED_MESSAGE,
        })
        .min(5, {
            message: "Password should be at least 5 symbols long",
        }),
    repeatPassword: z
        .string({
            message: REQUIRED_MESSAGE,
        })
        .min(5, {
            message: "Password should be at least 5 symbols long",
        }),
}).superRefine(({repeatPassword, password}, ctx) => {
    if (repeatPassword !== password) {
        ctx.addIssue({
            code: "custom",
            message: "Passwords do not match",
            path: ["repeatPassword"]
        })
    }
}));

export const loginForm = toTypedSchema(z.object({
    email: z
        .string({
            message: REQUIRED_MESSAGE,
        })
        .min(1, {
            message: REQUIRED_MESSAGE,
        })
        .email({
            message: "Wrong email format",
        }),
    password: z
        .string({
            message: REQUIRED_MESSAGE,
        })
        .min(5, {
            message: "Password should be at least 5 symbols long",
        }),
}));
