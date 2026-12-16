<div {{ $attributes->class('flex flex-col items-start') }}>
    <a class="hover:underline" :href="window.url(item.product.url_key + item.product.url_suffix)">
        <div class="font-semibold text-sm">@{{ item.product.name }}</div>
    </a>
    <div class="flex flex-wrap *:border-r *:last:border-r-0 -mx-2 *:px-2 text-muted text-xs subpixel-antialiased mt-2 *:mb-2 *:leading-3">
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
    @include('rapidez-ct::cart.partials.product.alert')
</div>
