<script setup lang="ts">

import {useVueFlow, VueFlow} from "@vue-flow/core";
import {onBeforeUnmount, onMounted, ref, watch} from "vue";
import EditorHeader from "@/components/apps/editor/EditorHeader.vue";
import {Controls} from "@vue-flow/controls";
import '@vue-flow/controls/dist/style.css';
import '@vue-flow/core/dist/style.css';
import '@vue-flow/core/dist/theme-default.css';
import CustomNode from "@/components/apps/editor/CustomNode.vue";
import {generateId, goToPage} from "@/lib/utils.ts";
import {useRoute} from "vue-router";
import axios from "axios";
import {Toaster} from "@/components/ui/sonner";
import {toast} from "vue-sonner";
import cloneDeep from 'lodash.clonedeep';
import {useEventSource} from "@vueuse/core";

const container = ref();
const header = ref();
const user = ref();
const vueFlowRef = ref();
const savedData = ref(null);
const isReadonly = ref(true);
const route = useRoute();
const {addNodes, removeNodes, getNodes, addEdges, getEdges, setNodes, setEdges, setInteractive} = useVueFlow()
const mercureHost = import.meta.env.VITE_MERCURE_URL
const host = import.meta.env.VITE_BACKEND_URL
const { data } = useEventSource(
    mercureHost + '/.well-known/mercure?topic=' + host + '/map/' + route.params.id,
    [],
    {
    withCredentials: true
})

watch(data, (newData) => {
    if (newData) {
        console.log(newData)
    }
})

const resizeHandler = () => {
    if (container.value && header.value) {
        container.value.style.width = `${window.innerWidth}px`;
        const availableHeight = window.innerHeight - header.value.header.getBoundingClientRect().height;
        container.value.style.height = `${availableHeight}px`;
    }

};

async function addNode() {
    if (isReadonly.value) {
        return;
    }

    const position = findPosition()

    const newNode = {
        id: generateId(),
        position,
        type: 'custom',
        data: {
            label: 'New Node',
            inputs: [],
            outputs: []
        }
    }

    if (await save({action: 'add', node: newNode})) {
        addNodes(cloneDeep(newNode))
        setTimeout(() => vueFlowRef.value?.fitView({duration: 500, padding: 0.2}), 100);
    }
}

async function save(data) {
    const id = route.params.id;

    return axios.post(import.meta.env.VITE_BACKEND_URL + '/map/' + id, data, {
        withCredentials: true
    })
        .then(response => {
            if (response.status !== 200) {
                toast.error('Oops, something went wrong')
                return false
            } else {
                return true
            }
        })
        .catch(error => {
            toast.error('Oops, something went wrong')
            return false
        })
}

function addChild(id) {
    if (isReadonly.value) {
        return;
    }

    if (!id) return;
    addChildNode(id, getNodes, addNodes, addEdges);
    setTimeout(() => vueFlowRef.value?.fitView({duration: 500}), 100);
}

function addChildNode(nodeId, nodes, addNodes, addEdges) {
    const horizontalSpacing = 250;
    const verticalSpacing = 100;

    const parentNode = nodes.value.find(n => n.id === nodeId);

    if (!parentNode) {
        console.warn(`Parent node with ID ${nodeId} not found`);
        return;
    }

    // Find all existing children of this node
    const children = nodes.value.filter(n =>
        n.data.parentId === parentNode.id
    );

    let newX = parentNode.position.x + horizontalSpacing;
    let newY = parentNode.position.y;

    if (children.length > 0) {
        const lastChild = children.reduce((prev, curr) =>
            prev.position.y > curr.position.y ? prev : curr
        );

        newY = lastChild.position.y + verticalSpacing;
    }

    const newPosition = {x: newX, y: newY};

    const newId = generateId();

    const newNode = {
        id: newId,
        type: 'custom',
        position: newPosition,
        data: {
            label: `New Node`,
            parentId: parentNode.id
        }
    };

    addNodes([newNode]);

    const {sourceHandle, targetHandle} = getBestHandlesBetweenNodes(parentNode, newNode);

    addEdges([
        {
            id: `edge-${parentNode.id}-${newId}`,
            source: parentNode.id,
            target: newId,
            sourceHandle,
            targetHandle,
        }
    ]);

    return newNode;
}

function addSibling(nodeId) {
    if (isReadonly.value) {
        return;
    }

    if (!nodeId) return;
    const currentNode = getNodes.value.find(n => n.id === nodeId);

    if (!currentNode) {
        console.warn(`Node with ID ${nodeId} not found`);
        return;
    }

    const parentId = currentNode.data.parentId;

    // If node has no parent, treat itself as parent ???
    const effectiveParentId = parentId || nodeId;
    addChildNode(effectiveParentId, getNodes, addNodes, addEdges);
    setTimeout(() => vueFlowRef.value?.fitView({duration: 500}), 100);
}

function getBestHandlesBetweenNodes(sourceNode, targetNode) {
    const dx = targetNode.position.x - sourceNode.position.x;
    const dy = targetNode.position.y - targetNode.position.y;

    // Determine direction
    const absX = Math.abs(dx);
    const absY = Math.abs(dy);

    let sourceHandle = 's-right';
    let targetHandle = 't-left';

    if (absX > absY) {
        // Horizontal: left/right
        if (dx < 0) {
            sourceHandle = 's-left';
            targetHandle = 't-right';
        } else {
            sourceHandle = 's-right';
            targetHandle = 't-left';
        }
    } else {
        // Vertical: top/bottom
        if (dy < 0) {
            sourceHandle = 's-top';
            targetHandle = 't-bottom';
        } else {
            sourceHandle = 's-bottom';
            targetHandle = 't-top';
        }
    }

    return {sourceHandle, targetHandle};
}

function findPosition() {
    if (getNodes.value.length > 0) {
        const [lastNode] = getNodes.value.slice(-1);
        return {x: lastNode.position.x + 100, y: lastNode.position.y + 100}
    }

    return {x: 200, y: 100}
}

async function removeNode(id: string) {
    if (isReadonly.value) {
        return;
    }

    if (await save({action: 'delete', node: {id: id}})) {
        removeNodes(id)
    }
}

function updateNodeData(id, newData) {
    // todo partial update
    const node = nodes.value.find(n => n.id === id);
    if (node) {
        node.data = newData;
    }
}

onMounted(() => {
    const id = route.params.id;
    axios.get(
        import.meta.env.VITE_BACKEND_URL + '/map/' + id,
        {
            withCredentials: true
        }
    )
        .then(response => {
            if (response.status === 200) {
                user.value = response.data.user
                savedData.value = response.data.graph
                isReadonly.value = user.value?.id !== response.data.map.creator.id
                    && response.data.permission === 1
                setInteractive(!isReadonly.value);
            }
        })
        .catch(error => {
            if (error.status === 401) {
                goToPage('/')
            } else {
                toast.error('Womp womp');
                console.error(error);
            }
        })
    resizeHandler();
    window.addEventListener('resize', resizeHandler);
});

onBeforeUnmount(() => {
    window.removeEventListener('resize', resizeHandler);
});

function onPaneReady() {
    if (savedData.value) {
        nodes.value = savedData.value.nodes;
        edges.value = savedData.value.edges;
        useVueFlow().fitView();
    }
}

const nodes = ref([]);
const edges = ref([]);
</script>

<template>
    <EditorHeader
        ref="header"
        :addNode="addNode"
        :user="user"
        v-if="user"
    />
    <div ref="container" class="flex w-full h-screen p-0 m-0">
        <VueFlow
            :nodes="nodes"
            :edges="edges"
            ref="vueFlowRef"
            v-if="user"
            @paneReady="onPaneReady"
        >
            <template #node-custom="nodeProps">
                <CustomNode
                    :data="nodeProps.data"
                    :id="nodeProps.id"
                    :removeNode="removeNode"
                    :addChild="addChild"
                    :addSibling="addSibling"
                    :isReadonly="isReadonly"
                    @update:data="(newData) => updateNodeData(nodeProps.id, newData)"
                />
            </template>
            <Controls/>
        </VueFlow>
    </div>
    <Toaster/>
</template>

<style scoped>

</style>
