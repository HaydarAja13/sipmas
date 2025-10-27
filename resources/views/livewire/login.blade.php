<div class="flex min-h-screen">
    <div class="fixed bottom-6 left-6 z-50">
        <flux:button x-data x-on:click="$flux.dark = ! $flux.dark" icon="moon" variant="subtle"
            aria-label="Toggle dark mode" />
    </div>
    <div class="flex-1 flex justify-center items-center relative">
        <div class="w-80 max-w-80 space-y-6">
            <flux:heading class="text-center" size="xl">Selamat Datang</flux:heading>
            <div class="space-y-4">
                <flux:button class="w-full" href="{{ route('google.login') }}">
                    <flux:icon.envelope />
                    Login dengan akun Polines
                </flux:button>

            </div>

            <flux:separator text="atau" />

            <div class="flex flex-col gap-6">
                <flux:input label="NIP" type="number" placeholder="Masukan NIP Anda" />

                <flux:field>
                    <div class="mb-3 flex justify-between">
                        <flux:label>Password</flux:label>

                        <flux:link href="#" variant="subtle" class="text-sm">Lupa password?</flux:link>
                    </div>

                    <flux:input type="password" placeholder="••••••••" viewable />
                </flux:field>

                <flux:button variant="primary" class="w-full">Log in</flux:button>
            </div>

            <flux:subheading class="text-center">
                SIPMAS V.1.0
            </flux:subheading>
        </div>
    </div>

    <div class="flex-1 p-4 max-lg:hidden">
        <div class="text-zinc-700 dark:text-white relative rounded-lg h-full w-full flex flex-col items-start justify-end p-16">
            <div class="flex items-center justify-center size-full">
                <img src="{{ asset('images/login.svg') }}" alt="">
            </div>
            <div class="flex gap-4">
                <flux:avatar icon="book-open" color="amber" size="xl" />
                <div class="flex flex-col justify-center font-medium">
                    <div class="text-lg">SIPMAS</div>
                    <div class="text-zinc-400">Sistem Presensi Mahasiswa</div>
                </div>
            </div>
        </div>
    </div>
</div>
