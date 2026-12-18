<script module lang="ts">
    import { dashboard } from '@/routes';
    import type { Team } from '@/types';

    export const layout = (props: { currentTeam?: Team | null }) => ({
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: props.currentTeam
                    ? dashboard(props.currentTeam.slug)
                    : '/',
            },
        ],
    });
</script>

<script lang="ts">
    import { page } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';

    const user = $derived(page.props.auth.user);
    const currentTeam = $derived(page.props.currentTeam);
    const roleLabel = $derived(
        user?.role === 'admin' ? 'Administrator' : 'Viewer',
    );
</script>

<AppHead title="Dashboard" />

<div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 sm:p-6">
    <section
        class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 p-6 text-white shadow-lg sm:p-10"
    >
        <div
            class="pointer-events-none absolute -right-16 -top-20 size-72 rounded-full bg-indigo-400/10 blur-3xl"
        ></div>
        <div
            class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
        >
            <div class="flex flex-col gap-3">
                <span
                    class="w-fit rounded-full border border-white/15 bg-white/5 px-3 py-1 text-xs font-medium tracking-wide text-indigo-100"
                >
                    KATALOG PERALATAN KANTOR
                </span>
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight sm:text-3xl">
                        Selamat datang, {user?.name ?? 'Pengguna'}
                    </h1>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-300">
                        Anda berhasil masuk. Kelola akun dan ruang kerja Anda dari
                        dashboard ini.
                    </p>
                </div>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 px-5 py-4">
                <p
                    class="text-xs font-medium uppercase tracking-wider text-slate-300"
                >
                    Peran akun
                </p>
                <p class="mt-1 text-lg font-semibold">{roleLabel}</p>
            </div>
        </div>
    </section>

    <section class="grid gap-4 md:grid-cols-2">
        <article
            class="rounded-2xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border"
        >
            <p class="text-sm text-muted-foreground">Username</p>
            <p class="mt-2 text-lg font-semibold">
                {user?.username ?? user?.email}
            </p>
            <p class="mt-1 text-sm text-muted-foreground">
                Gunakan nama pengguna ini untuk masuk kembali.
            </p>
        </article>
        <article
            class="rounded-2xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border"
        >
            <p class="text-sm text-muted-foreground">Ruang kerja aktif</p>
            <p class="mt-2 text-lg font-semibold">
                {currentTeam?.name ?? 'Belum ada ruang kerja'}
            </p>
            <p class="mt-1 text-sm text-muted-foreground">
                Katalog dan pengaturan tim akan tersedia di ruang kerja ini.
            </p>
        </article>
    </section>

    <section
        class="rounded-2xl border border-sidebar-border/70 bg-card p-6 dark:border-sidebar-border"
    >
        <h2 class="text-lg font-semibold">Dashboard siap digunakan</h2>
        <p class="mt-2 max-w-2xl text-sm leading-6 text-muted-foreground">
            Akun Anda sudah aktif. Gunakan navigasi di samping untuk mengatur profil,
            keamanan, dan tim sebelum mulai mengelola katalog peralatan kantor.
        </p>
    </section>
</div>
