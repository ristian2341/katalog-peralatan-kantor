<script module lang="ts">
    import { dashboard } from '@/routes';
    import { index as usersIndex } from '@/routes/users';
    import type { Team as TeamLayoutProps } from '@/types';

    export const layout = (props: { currentTeam: TeamLayoutProps }) => ({
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(props.currentTeam.slug),
            },
            {
                title: 'Data User',
                href: usersIndex(props.currentTeam.slug),
            },
        ],
    });
</script>

<script lang="ts">
    import { page } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import type { Team } from '@/types';

    type TeamMember = {
        id: number;
        username: string | null;
        name: string;
        email: string;
        role: 'admin' | 'viewer';
        teamRole: string;
    };

    let { members }: { members: TeamMember[] } = $props();
    const currentTeam = $derived(page.props.currentTeam as Team);
</script>

<AppHead title="Data User" />

<div class="flex flex-col gap-6 p-4 sm:p-6">
    <section
        class="rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 p-6 text-white shadow-lg sm:p-8"
    >
        <p class="text-xs font-medium uppercase tracking-wider text-indigo-200">
            {currentTeam.name}
        </p>
        <h1 class="mt-2 text-2xl font-semibold tracking-tight">Data User</h1>
        <p class="mt-2 text-sm leading-6 text-slate-300">
            Daftar akun yang menjadi anggota tim ini.
        </p>
    </section>

    <section
        class="overflow-hidden rounded-2xl border border-sidebar-border/70 bg-card shadow-sm dark:border-sidebar-border"
    >
        <div
            class="flex items-center justify-between border-b border-border px-4 py-4 sm:px-6"
        >
            <h2 class="font-semibold">Anggota tim</h2>
            <span class="text-sm text-muted-foreground"
                >{members.length} user</span
            >
        </div>

        {#if members.length > 0}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead
                        class="border-b border-border bg-muted/50 text-xs font-semibold tracking-wide text-muted-foreground uppercase"
                    >
                        <tr>
                            <th scope="col" class="px-4 py-3">Username</th>
                            <th scope="col" class="px-4 py-3">Nama</th>
                            <th scope="col" class="px-4 py-3">Email</th>
                            <th scope="col" class="px-4 py-3">Role akun</th>
                            <th scope="col" class="px-4 py-3">Role tim</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/70">
                        {#each members as member (member.id)}
                            <tr class="transition hover:bg-muted/30">
                                <td class="px-4 py-4 font-medium">
                                    {member.username || '—'}
                                </td>
                                <td class="px-4 py-4 font-semibold">
                                    {member.name}
                                </td>
                                <td class="px-4 py-4 text-muted-foreground">
                                    {member.email}
                                </td>
                                <td class="px-4 py-4">
                                    <span
                                        class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {member.role ===
                                        'admin'
                                            ? 'bg-indigo-500/10 text-indigo-700 dark:text-indigo-300'
                                            : 'bg-muted text-muted-foreground'}"
                                    >
                                        {member.role === 'admin'
                                            ? 'Admin'
                                            : 'Viewer'}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-muted-foreground">
                                    {member.teamRole}
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
        {:else}
            <p class="px-6 py-10 text-center text-sm text-muted-foreground">
                Belum ada anggota dalam tim ini.
            </p>
        {/if}
    </section>
</div>
