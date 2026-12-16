<toggler v-slot="{ toggle, isOpen }">
    <div class="*:pt-2.5 *:first:pt-0 mb-2.5 flex w-full flex-col gap-2.5 divide-y divide-dashed border-b border-dashed pb-2.5">
        <div v-for="(item, index) in cart.value.items" v-show="isOpen || index < 2" class="flex gap-3">
            <div class="bg-primary/10">
                <img
                    v-if="item.configured_variant?.image"
                    class="max-h-20 w-20 shrink-0 object-contain mix-blend-darken bg-white"
                    :alt="item.product.name"
                    :src="resizedPath(item.configured_variant?.image.url + '.webp', '200')"
                />
                <img
                    v-else-if="item.product.image"
                    class="max-h-20 w-20 shrink-0 object-contain mix-blend-darken bg-white"
                    :alt="item.product.name"
                    :src="resizedPath(item.product.image.url + '.webp', '200')"
                />
            </div>
            <div class="flex flex-col">
                <span class="line-clamp-1 text-sm font-semibold">
                    @{{ item.product.name }}
                </span>
                <div class="*:border-r *:last:border-r-0 *:last:pr-0 *:pr-2 flex flex-wrap gap-x-2 text-xs text-muted">
                    <div class="*:border-r *:px-2 *:mb-2 *:leading-3 -mx-2 mt-2 flex flex-wrap text-xs text-muted subpixel-antialiased">
                        <div v-for="option in item.configurable_options">
                            @{{ option.value_label }}
                        </div>
                        <div v-for="option in item.customizable_options">
                            @{{ option.label }}: @{{ option.values[0].label || option.values[0].value }}
                        </div>
                        <template v-for="option in config.cart_attributes">
                            <div v-if="item.product.attribute_values?.[option]?.value?.length">
                                @{{ item.product.attribute_values[option].label }}: <span v-html="item.product.attribute_values[option].value.join(', ')"></span>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
        <button v-if="cart.value.items.length > 2" class="flex items-center pb-1 gap-1 border-t-0! pt-0! hover:underline" @click="toggle">
            <template v-if="isOpen">
                @lang('Show less products')
            </template>
            <template v-else>
                @lang('Show all products')
            </template>
            <x-heroicon-o-chevron-down stroke-width="2.5" v-bind:class="{'rotate-180': isOpen}" class="size-3.5 transition-all" />
        </button>
    </div>
</toggler>
