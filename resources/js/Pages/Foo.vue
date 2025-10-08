<script setup>
import { Head } from '@inertiajs/vue3'

defineProps({ items: Object })
</script>

<template>
    <Head title="Welcome" />
    <h1 class='font-bold my-16'>Foo Vue Welcome</h1>


    <ul v-for="item in items">
        <li class='bg-zinc-100 p-4 my-2'>{{ item.name }}</li>
    </ul>

</template>
