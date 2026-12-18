<script module lang="ts">
    export const layout = {
        title: 'Masuk ke akun Anda',
        description: 'Masuk untuk mengelola katalog peralatan kantor',
    };
</script>

<script lang="ts">
    import { Form } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import PasswordInput from '@/components/PasswordInput.svelte';
    import TextLink from '@/components/TextLink.svelte';
    import { Button } from '@/components/ui/button';
    import { Checkbox } from '@/components/ui/checkbox';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { Spinner } from '@/components/ui/spinner';
    import { register } from '@/routes';
    import { store } from '@/routes/login';
    import { request } from '@/routes/password';

    let {
        status = '',
        canResetPassword,
        canRegister,
        isLocal = false,
    }: {
        status?: string;
        canResetPassword: boolean;
        canRegister: boolean;
        isLocal?: boolean;
    } = $props();
</script>

<AppHead title="Masuk" />

{#if status}
    <div class="mb-4 text-center text-sm font-medium text-green-600">
        {status}
    </div>
{/if}

<Form
    {...store.form()}
    resetOnSuccess={['password']}
    class="flex flex-col gap-6"
>
    {#snippet children({ errors, processing })}
        <div class="grid gap-6">
            <div class="grid gap-2">
                <Label for="username">Username atau email</Label>
                <Input
                    id="username"
                    type="text"
                    name="username"
                    required
                    autocomplete="username"
                    placeholder="admin"
                />
                <InputError message={errors.username} />
            </div>

            <div class="grid gap-2">
                <div class="flex items-center justify-between">
                    <Label for="password">Kata sandi</Label>
                </div>
                <PasswordInput
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                />
                <InputError message={errors.password} />
            </div>

            <div class="flex items-center justify-between">
                <Label for="remember" class="flex items-center space-x-3">
                    <Checkbox id="remember" name="remember" />
                    <span>Ingat saya</span>
                </Label>
            </div>

            {#if isLocal}
                <div
                    class="rounded-lg border border-dashed border-border bg-muted/40 p-3 text-sm text-muted-foreground"
                >
                    <p class="font-medium text-foreground">Akun demo lokal</p>
                    <p>Username: <code>admin</code> · Kata sandi: <code>admin</code></p>
                    <p class="mt-1 text-xs">Gunakan hanya di lingkungan lokal.</p>
                </div>
            {/if}

            <Button
                type="submit"
                class="mt-4 w-full"
                disabled={processing}
                data-test="login-button"
            >
                {#if processing}<Spinner />{/if}
                Masuk
            </Button>
        </div>

        {#if canRegister}
            <div class="text-center text-sm text-muted-foreground">
                Belum punya akun?
                <TextLink href={register()}>Daftar</TextLink>
            </div>
        {/if}
    {/snippet}
</Form>
