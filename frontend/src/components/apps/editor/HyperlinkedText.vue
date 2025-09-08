<script lang="ts">
import { h } from "vue"

//todo test if this even works
export default {
    props: {
        tag: {
            type: String,
            required: true,
            default: "p",
        },
        text: {
            type: String,
            default: null,
        },
        className: {
            type: [String, Array],
            required: false,
            default: "",
        },
        hyperLinkClass: {
            type: [String, Array],
            required: false,
            default: "",
        },
    },
    setup(props) {
        const addHttps = (url) => {
            return url.startsWith("http://") || url.startsWith("https://")
                ? url
                : `https://${url.startsWith("www.") ? "" : "www."}${url}`
        }

        const urlRegex = /\b(?:https?:\/\/|www\.)\S+\b/gi

        const processText = (text) => {
            const parts = []
            let lastIndex = 0
            let match

            while ((match = urlRegex.exec(text)) !== null) {
                if (lastIndex < match.index) {
                    parts.push(text.slice(lastIndex, match.index))
                }
                parts.push(h("a", {
                    href: addHttps(match[0]),
                    target: "_blank",
                    class: props.hyperLinkClass,
                }, match[0]))
                lastIndex = urlRegex.lastIndex
            }

            if (lastIndex < text.length) {
                parts.push(text.slice(lastIndex))
            }

            return parts
        }

        const lines = props.text ? props?.text?.split("\n") : []
        const children = lines.reduce((accumulator, line, index) => {
            const lineElements = processText(line)

            if (index > 0) {
                accumulator.push(h("br"))
            }

            return accumulator.concat(lineElements)
        }, [])

        return () => h(
            props?.tag,
            {
                class: props?.className,
            },
            children,
        )
    },
}

</script>

<template>

</template>

<style scoped>

</style>
