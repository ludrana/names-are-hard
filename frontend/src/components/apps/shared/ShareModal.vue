<script setup lang="ts">
import { Button } from "@/components/ui/button"
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogHeader,
    DialogTitle,
    DialogTrigger,
} from "@/components/ui/dialog"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import {SendHorizontal} from "lucide-vue-next";

const mock = [
    {
        name: '1',
        status: 'owner'
    },
    {
        name: '1',
        status: 'owner'
    },
    {
        name: '1',
        status: 'owner'
    },
    {
        name: '1',
        status: 'owner'
    },
    {
        name: '1',
        status: 'owner'
    },
]
</script>

<template>
<Dialog>
    <DialogTrigger>
        <slot></slot>
    </DialogTrigger>
    <DialogContent class="sm:max-w-[60vw] grid-rows-[auto_minmax(0,1fr)_auto] p-0 max-h-[90dvh]">
        <DialogHeader class="p-6 pb-3">
            <DialogTitle>Share your mindmap</DialogTitle>
            <DialogDescription>Send invites to start working together</DialogDescription>
            <div class="flex gap-2">
                <Input :placeholder="'Enter email...'"></Input>
                <Button class="w-">
                    <SendHorizontal />
                </Button>
            </div>
        </DialogHeader>

        <div class="grid gap-4 pb-4 overflow-y-auto px-6">
            <div v-for="item in mock" class="flex justify-between">
                <Label>{{ item.name }}</Label>
                <Label>{{ item.status }}</Label>
            </div>
        </div>

    </DialogContent>
</Dialog>
</template>

<style scoped>

</style>
