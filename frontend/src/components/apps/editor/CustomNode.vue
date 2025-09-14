<script setup lang="ts">

import {Handle, Position} from "@vue-flow/core";
import {NodeToolbar} from "@vue-flow/node-toolbar";
import {Button} from "@/components/ui/button";
import {Tooltip, TooltipContent, TooltipProvider, TooltipTrigger} from "@/components/ui/tooltip";
import {Baseline, EllipsisVertical, Image, Palette, Paperclip, Smile, Text, Trash2, Workflow} from "lucide-vue-next";
import {Menubar, MenubarContent, MenubarItem, MenubarMenu, MenubarTrigger} from "@/components/ui/menubar";
import {ref} from "vue";
import {ColorPicker} from "primevue";

interface NodeData {
    label: string,
    toolbarVisible: boolean
    toolbarPosition: Position
}

interface Props {
    id: string,
    data: NodeData,
    removeNode: Function,
    addChild: Function,
    addSibling: Function,
    isReadonly: boolean,
}

const props = defineProps<Props>()

const emit = defineEmits(['update:data']);

const isEditing = ref(false);
const localLabel = ref(props.data.label);
const input = ref(null);
const nodeColor = ref('abcdef');
const textColor = ref('');

function startEditing() {
    isEditing.value = true;
    // Focus input after next tick (after DOM update)
    setTimeout(() => input.value?.focus(), 0);
}

function saveLabel() {
    if (localLabel.value.trim()) {
        emit('update:data', {
            ...props.data,
            label: localLabel.value
        });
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
                <!--                todo maybe not?-->
                <TooltipTrigger as-child>
                    <Button variant="ghost">
                        <Workflow/>
                    </Button>
                </TooltipTrigger>
                <TooltipContent>
                    <p>Add connection</p>
                </TooltipContent>
            </Tooltip>
        </TooltipProvider>
        <TooltipProvider>
            <Tooltip>
                <TooltipTrigger as-child>
                    <Button variant="ghost">
                        <Text/>
                    </Button>
                </TooltipTrigger>
                <TooltipContent>
                    <p>Add note</p>
                </TooltipContent>
            </Tooltip>
        </TooltipProvider>
        <TooltipProvider>
            <Tooltip>
                <TooltipTrigger as-child>
                    <Button variant="ghost">
                        <Image/>
                    </Button>
                </TooltipTrigger>
                <TooltipContent>
                    <p>Add image</p>
                </TooltipContent>
            </Tooltip>
        </TooltipProvider>
        <TooltipProvider>
            <Tooltip>
                <TooltipTrigger as-child>
                    <Button variant="ghost">
                        <Paperclip/>
                    </Button>
                </TooltipTrigger>
                <TooltipContent>
                    <p>Add file</p>
                </TooltipContent>
            </Tooltip>
        </TooltipProvider>
        <TooltipProvider>
            <Tooltip>
                <TooltipTrigger as-child>
                    <Button variant="ghost">
                        <Smile/>
                    </Button>
                </TooltipTrigger>
                <TooltipContent>
                    <p>Add icon</p>
                </TooltipContent>
            </Tooltip>
        </TooltipProvider>
        <TooltipProvider>
            <Tooltip>
                <TooltipTrigger as-child>
                    <ColorPicker v-model="nodeColor"></ColorPicker>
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
                        <ColorPicker v-model="textColor"></ColorPicker>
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
                    <!--                    <MenubarSeparator/>-->
                    <!--                    <MenubarItem>Cut-->
                    <!--                        <MenubarShortcut>Ctrl+X</MenubarShortcut>-->
                    <!--                    </MenubarItem>-->
                    <!--                    <MenubarItem>Copy-->
                    <!--                        <MenubarShortcut>Ctrl+C</MenubarShortcut>-->
                    <!--                    </MenubarItem>-->
                    <!--                    <MenubarItem>Paste-->
                    <!--                        <MenubarShortcut>Ctrl+V</MenubarShortcut>-->
                    <!--                    </MenubarItem>-->
                </MenubarContent>
            </MenubarMenu>
        </Menubar>
    </NodeToolbar>

    <div class="vue-flow__node-default">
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
                placeholder="Enter label"
            />
        </div>

        <div v-else @dblclick="startEditing" class="cursor-pointer select-none">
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
