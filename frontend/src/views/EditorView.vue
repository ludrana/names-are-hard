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
const {addNodes, removeNodes, getNodes, addEdges, getEdges, setNodes, setEdges, setInteractive, onNodeDragStop} = useVueFlow()
const mercureHost = import.meta.env.VITE_MERCURE_URL
const host = import.meta.env.VITE_BACKEND_URL
const { data } = useEventSource(
    mercureHost + '/.well-known/mercure?topic=' + host + '/map/' + route.params.id,
    [],
    {
    withCredentials: true
})

watch(data, (newData) => {
    console.log(data, newData);
    if (newData) {
        handleCollaborationEvent(JSON.parse(newData))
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
            data: {
                text: '222222',
                node: 'ffffff'
            }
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

async function addChild(id) {
    if (isReadonly.value) {
        return;
    }

    if (!id) return;
    const data = addChildNode(id, getNodes);

    if (!data) return;
    if (await save(data)) {
        addNodes([data.node])
        addEdges([data.edge])
        setTimeout(() => vueFlowRef.value?.fitView({duration: 500}), 100);
    }
}

function addChildNode(nodeId, nodes) {
    const horizontalSpacing = 250;
    const verticalSpacing = 100;

    const parentNode = nodes.value.find(n => n.id === nodeId);

    if (!parentNode) {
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
            parentId: parentNode.id,
            data: {
                text: '222222',
                node: 'ffffff'
            }
        }
    };

    const {sourceHandle, targetHandle} = getBestHandlesBetweenNodes(parentNode, newNode);
    const newEdge = {
        id: `edge-${parentNode.id}-${newId}`,
        source: parentNode.id,
        target: newId,
        sourceHandle,
        targetHandle,
    }

    return {action: 'add', node: newNode, edge: newEdge};
}

async function addSibling(nodeId) {
    if (isReadonly.value) {
        return;
    }

    if (!nodeId) return;
    const currentNode = getNodes.value.find(n => n.id === nodeId);

    if (!currentNode) {
        return;
    }

    const parentId = currentNode.data.parentId;
    const data = addChildNode(parentId, getNodes);
    if (!data) return;

    if (await save(data)) {
        addNodes([data.node])
        addEdges([data.edge])
        setTimeout(() => vueFlowRef.value?.fitView({duration: 500}), 100);
    }
}

function getBestHandlesBetweenNodes(sourceNode, targetNode) {
    const dx = targetNode.position.x - sourceNode.position.x;
    const dy = targetNode.position.y - targetNode.position.y;
    let sourceHandle = 's-right';
    let targetHandle = 't-left';

    if (Math.abs(dx) > Math.abs(dy)) {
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

async function changeColor(id:string, color: string, type: string) {
    if (isReadonly.value) {
        return;
    }

    if (!id) return;
    const currentNode = getNodes.value.find(n => n.id === id);
    if (!currentNode) return;

    if (type === 'text') {
        currentNode.data.data.text = color;
    } else {
        currentNode.data.data.node = color;
    }
}

onNodeDragStop(({ event, nodes: changedNodes, node }) => {
    if (!node) return;
    updateNodeData(node.id, node);
});

async function updateNodeData(id, newData) {
    if (isReadonly.value) return;

    let node = nodes.value.find(n => n.id === id);
    if (node) {
        if (await save({action: 'edit', node: {...newData, selected: false}})) {
            node = newData;
        }
    }
}

function handleCollaborationEvent(event) {
    const { action, node, edge, senderId } = event
    console.log(action, node, edge, senderId);

    if (senderId === user.value.id) {
        console.log('userId', user.value.id);
        return
    }

    switch (action) {
        case 'add':
            if (node) {
                addNodes([node])
            }
            if (edge) {
                addEdges([edge])
            }
            break

        case 'edit':
            if (node) {
                updateNodeInPlace(node)
            }
            if (edge) {
                updateEdgeInPlace(edge)
            }
            break

        case 'delete':
            if (node) {
                removeNode(node.id)
            }
            break
    }
}

// Helper: Update existing node in place (VueFlow-reactive)
function updateNodeInPlace(updatedNode) {
    const existing = getNodes.value.find(n => n.id === updatedNode.id)
    if (!existing) return
    Object.assign(existing, updatedNode)
}

// Helper: Update existing edge in place
function updateEdgeInPlace(updatedEdge) {
    const existing = getEdges.value.find(e => e.id === updatedEdge.id)
    if (!existing) return
    Object.assign(existing, updatedEdge)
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
                    :position="nodeProps.position"
                    :removeNode="removeNode"
                    :addChild="addChild"
                    :addSibling="addSibling"
                    :isReadonly="isReadonly"
                    :changeColor="changeColor"
                    :update="updateNodeData"
                />
            </template>
            <Controls/>
        </VueFlow>
    </div>
    <Toaster/>
</template>

<style scoped>

</style>
