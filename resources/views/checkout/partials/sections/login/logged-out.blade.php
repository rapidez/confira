<checkout-login v-slot="checkoutLogin" v-bind:allow-passwordless="Boolean({{ (int) config('rapidez.frontend.allow_guest_on_existing_account') }})" v-bind:allow-guest="Boolean({{ (int) Rapidez::config('checkout/options/guest_checkout') }})">
    <fieldset partial-submit v-on:partial-submit="(ev) => checkoutLogin.go().then(ev.detail.resolve).catch(ev.detail.reject)" class="grid gap-4 sm:gap-5 md:items-end md:grid-cols-2">
        <x-rapidez-ct::label.animated class="col-span-full">
            <x-slot:label>
                @lang('Email')
            </x-slot:label>
            <x-rapidez-ct::input.animated
                name="email"
                autocomplete="email"
                type="email"
                v-model.lazy="checkoutLogin.email"
                v-bind:disabled="window.app.config.globalProperties.loggedIn.value"
                v-on:change="() => checkoutLogin.go()"
                class="justify-center"
                required
                placeholder
            />
        </x-rapidez-ct::label.animated>
        <template v-if="!checkoutLogin.isEmailAvailable">
            <x-rapidez-ct::input.password
                name="password"
                v-model="checkoutLogin.password"
                v-bind:required="!checkoutLogin.allowPasswordless"
                data-testid="password-input"
            />
            <p class="text-muted">
                @lang('You already have an account with this e-mail address. Please log in to continue.')
                <a href="{{ route('account.forgotpassword') }}" class="underline hover:no-underline">@lang('Forgot your password?')</a>
            </p>
            <div>
                <x-rapidez::button.secondary type="button" v-on:click="checkoutLogin.go" data-testid="login">
                    @lang('Login')
                </x-rapidez::button.secondary>
            </div>
        </template>
    </fieldset>
    <p v-if="checkoutLogin.isEmailAvailable" class="self-end text-muted pb-6">
        @lang('We will only use your information to communicate with you about your order.')
    </p>
</checkout-login>
