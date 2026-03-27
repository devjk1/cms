<template>
    <div class="flex flex-col gap-4 max-w-3xl p-8 rounded-md bg-brand-modal">
        <slot />
        <div class="mt-4 sm:flex sm:justify-end sm:items-center sm:gap-3">
            <slot name="buttons" />
        </div>
    </div>
</template>
