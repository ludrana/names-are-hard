<script setup lang="ts">

import {Handle, Position} from "@vue-flow/core";
import {NodeToolbar} from "@vue-flow/node-toolbar";
import {Button} from "@/components/ui/button";
import {Tooltip, TooltipContent, TooltipProvider, TooltipTrigger} from "@/components/ui/tooltip";
import {EllipsisVertical, Image, Paperclip, Smile, Text, Trash2} from "lucide-vue-next";
import {Menubar, MenubarContent, MenubarItem, MenubarMenu, MenubarTrigger} from "@/components/ui/menubar";
import {computed, isReadonly, ref} from "vue";
import {ColorPicker} from "primevue";

interface NodeData {
    label: string,
    toolbarVisible: boolean
    toolbarPosition: Position
    data: {
        text: string,
        node: string,
    }
}

interface Props {
    id: string,
    position: {
        x: number,
        y: number
    },
    data: NodeData,
    removeNode: Function,
    addChild: Function,
    addSibling: Function,
    changeColor: Function,
    update: Function,
    isReadonly: boolean,
}

const props = defineProps<Props>()

const isEditing = ref(false);
const localLabel = ref(props.data.label);
const input = ref(null);

const nodeColor = computed(() => props.data.data.node || 'ffffff')
const textColor = computed(() => props.data.data.text || '222222')

function startEditing() {
    if (props.isReadonly) return;

    isEditing.value = true;
    // Focus input after next tick (after DOM update)
    setTimeout(() => input.value?.focus(), 0);
}

function saveLabel() {
    if (localLabel.value.trim()) {
        props.update(props.id, {
            id: props.id,
            position: props.position,
            type: 'custom',
            data: {...props.data, label: localLabel.value}
            })
        isEditing.value = false;
    }
}
</script>

<template>
    <NodeToolbar
        :is-visible="data.toolbarVisible && !isReadonly"
        :position="data.toolbarPosition"
    >
        <TooltipProvider>
            <Tooltip>
                <TooltipTrigger as-child>
                    <ColorPicker
                        :model-value="nodeColor"
                        @valueChange="value => {
                            changeColor(id, value, 'node');
                            update(id, {id: id, position: position, type: 'custom', data: data})
                        }"
                    >
                    </ColorPicker>
                </TooltipTrigger>
                <TooltipContent>
                    <p>Node color</p>
                </TooltipContent>
            </Tooltip>
        </TooltipProvider>
        <TooltipProvider>
            <Tooltip>
                <TooltipTrigger as-child>
                    <Button variant="ghost">
                        <ColorPicker
                            :model-value="textColor"
                            @valueChange="value => {
                                changeColor(id, value, 'text');
                                update(id, {id: id, position: position, type: 'custom', data: props.data})
                            }"
                        >
                        </ColorPicker>
                    </Button>
                </TooltipTrigger>
                <TooltipContent>
                    <p>Text color</p>
                </TooltipContent>
            </Tooltip>
        </TooltipProvider>
        <TooltipProvider>
            <Tooltip>
                <TooltipTrigger as-child>
                    <Button variant="ghost" @click="removeNode(id)">
                        <Trash2/>
                    </Button>
                </TooltipTrigger>
                <TooltipContent>
                    <p>Delete node</p>
                </TooltipContent>
            </Tooltip>
        </TooltipProvider>
        <Menubar class="w-fit">
            <MenubarMenu>
                <MenubarTrigger as-child>
                    <Button variant="ghost">
                        <EllipsisVertical/>
                    </Button>
                </MenubarTrigger>
                <MenubarContent>
                    <MenubarItem @click="addChild(id)">Add child</MenubarItem>
                    <MenubarItem @click="addSibling(id)">Add sibling</MenubarItem>
                </MenubarContent>
            </MenubarMenu>
        </Menubar>
    </NodeToolbar>

    <div class="vue-flow__node-default" :style="{background: `#${nodeColor}`}">
        <Handle id="t-top" type="target" :position="Position.Top" style="opacity: 0"/>
        <Handle id="s-top" type="source" :position="Position.Top" style="opacity: 0"/>
        <Handle id="t-right" type="target" :position="Position.Right" style="opacity: 0"/>
        <Handle id="s-right" type="source" :position="Position.Right" style="opacity: 0"/>
        <Handle id="t-left" type="target" :position="Position.Left" style="opacity: 0"/>
        <Handle id="s-left" type="source" :position="Position.Left" style="opacity: 0"/>
        <Handle id="t-bottom" type="target" :position="Position.Bottom" style="opacity: 0"/>
        <Handle id="s-bottom" type="source" :position="Position.Bottom" style="opacity: 0"/>
        <div v-if="isEditing" class="flex">
            <input
                ref="input"
                v-model="localLabel"
                @keyup.enter="saveLabel"
                @blur="saveLabel"
                autofocus
                class="border rounded px-2 py-1 text-sm w-full"
                :style="{
                    color: `#${textColor}`
                }"
                placeholder="Enter label"
            />
        </div>

        <div v-else
             @dblclick="startEditing"
             class="cursor-pointer select-none"
             :style="{
                    color: `#${textColor}`
                }"
        >
            {{ localLabel || 'Double-click to edit' }}
        </div>
    </div>
</template>

<style>
.vue-flow__node-toolbar {
    display: flex;
    align-items: center;
    padding: 0.25rem;

    border: 2px solid var(--muted-foreground);
    border-radius: var(--radius);
    background: var(--color-background);
}
</style>
