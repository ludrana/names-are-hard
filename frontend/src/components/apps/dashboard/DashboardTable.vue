<script setup lang="ts">
import {type ColumnDef, FlexRender, getCoreRowModel, useVueTable,} from '@tanstack/vue-table';
import {Table, TableBody, TableCell, TableHead, TableHeader, TableRow} from "@/components/ui/table";
import {h} from "vue";
import {goToPage} from "@/lib/utils.ts";
import {Share2} from "lucide-vue-next";

export interface TableRowData {
    id: number;
    name: string;
    created_at: string; // ISO date string like '2025-06-07 00:00:24'
    is_authored: 0 | 1; // Binary flag
    is_shared: 0 | 1;   // Binary flag
    username: string;
    last_edit?: string; // Optional field
}

// Define columns dynamically
const columns: ColumnDef<TableRowData>[] = [
    {
        id: 'id',
    },
    {
        accessorKey: 'name',
        header: () => h('div', 'Name'),
        cell: ({row}) => {
            const isShared = row.original.is_shared

            return h('div', { class: 'font-medium inline-flex gap-1' }, [
                row.getValue('name'),
                isShared ? h(Share2, { class: 'size-5' }) : null
            ])
        },
    },
    {
        accessorKey: 'created_at',
        header: () => h('div', 'Created At'),
        cell: ({row}) => {
            const formatted = formatDate(row.getValue('created_at'))
            return h('div', {class: 'font-medium'}, formatted)
        },
    },
    {
        accessorKey: 'last_edit',
        header: () => h('div', 'Last Edit'),
        cell: ({row}) => {
            const formatted = formatDate(row.getValue('last_edit') ?? row.getValue('created_at'))
            return h('div', {class: 'font-medium'}, formatted)
        },
    },
    {
        accessorKey: 'username',
        header: () => h('div', 'Author'),
        cell: ({row}) => {
            return h('div', {class: 'font-medium'}, row.getValue('username'))
        },
    },
];

function formatDate(dateString: string) {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    }).format(date);
}

const props = defineProps(['data'])

// Create table instance
const table = useVueTable({
    get data() {
        return props.data
    },
    get columns() {
        return columns
    },
    getCoreRowModel: getCoreRowModel(),
});

function navToEdit(id: number) {
    goToPage('/editor/' + id)
}
</script>

<template>
    <div class="w-90% m-4">
        <Table class="rounded-md border">
            <TableHeader>
                <TableRow v-for="headerGroup in table.getHeaderGroups()" :key="headerGroup.id">
                    <TableHead v-for="header in headerGroup.headers" :key="header.id">
                        <FlexRender
                            v-if="!header.isPlaceholder" :render="header.column.columnDef.header"
                            :props="header.getContext()"
                        />
                    </TableHead>
                </TableRow>
            </TableHeader>

            <TableBody>
                <template v-if="table.getRowModel().rows?.length">
                    <TableRow
                        v-for="row in table.getRowModel().rows" :key="row.id"
                        :data-state="row.getIsSelected() ? 'selected' : undefined"
                        @click="navToEdit(row.original.id)"
                    >
                        <TableCell v-for="cell in row.getVisibleCells()" :key="cell.id">
                            <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()"/>
                        </TableCell>
                    </TableRow>
                </template>
                <template v-else>
                    <TableRow>
                        <TableCell :colspan="columns.length" class="h-24 text-center">
                            No results.
                        </TableCell>
                    </TableRow>
                </template>
            </TableBody>
        </Table>
    </div>
</template>

<style scoped>

</style>
