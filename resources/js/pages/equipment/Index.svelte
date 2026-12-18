<script module lang="ts">
    import { dashboard } from '@/routes';
    import { index as equipmentIndex } from '@/routes/equipment';
    import type { Team as TeamLayoutProps } from '@/types';

    export const layout = (props: { currentTeam: TeamLayoutProps }) => ({
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(props.currentTeam.slug),
            },
            {
                title: 'Peralatan Kantor',
                href: equipmentIndex(),
            },
        ],
    });
</script>

<script lang="ts">
    import { Link, router } from '@inertiajs/svelte';
    import MapPin from 'lucide-svelte/icons/map-pin';
    import Package from 'lucide-svelte/icons/package';
    import Pencil from 'lucide-svelte/icons/pencil';
    import Plus from 'lucide-svelte/icons/plus';
    import Search from 'lucide-svelte/icons/search';
    import Trash2 from 'lucide-svelte/icons/trash-2';
    import AppHead from '@/components/AppHead.svelte';
    import { create, destroy, edit } from '@/routes/equipment';
    import type { EquipmentCondition, EquipmentItem } from '@/types';

    let {
        equipment,
        canManage,
    }: {
        equipment: EquipmentItem[];
        canManage: boolean;
    } = $props();

    let query = $state('');
    let selectedCategory = $state('Semua kategori');

    const categories = $derived([
        'Semua kategori',
        ...new Set(equipment.map((item) => item.category)),
    ]);
    const filteredEquipment = $derived(
        equipment.filter((item) => {
            const searchText =
                `${item.code} ${item.name} ${item.category} ${item.location} ${item.notes ?? ''}`.toLowerCase();

            return (
                searchText.includes(query.toLowerCase()) &&
                (selectedCategory === 'Semua kategori' ||
                    item.category === selectedCategory)
            );
        }),
    );
    const totalQuantity = $derived(
        equipment.reduce((total, item) => total + item.quantity, 0),
    );

    const conditionLabel = (condition: EquipmentCondition) =>
        ({
            baik: 'Baik',
            perlu_perbaikan: 'Perlu perbaikan',
            rusak: 'Rusak',
        })[condition];

    const conditionClass = (condition: EquipmentCondition) =>
        ({
            baik: 'bg-emerald-500/10 text-emerald-700 dark:text-emerald-300',
            perlu_perbaikan:
                'bg-amber-500/10 text-amber-700 dark:text-amber-300',
            rusak: 'bg-rose-500/10 text-rose-700 dark:text-rose-300',
        })[condition];

    const removeEquipment = (item: EquipmentItem) => {
        if (
            window.confirm(
                `Hapus ${item.name} (${item.code}) dari katalog peralatan?`,
            )
        ) {
            router.delete(destroy.url(item.id), { preserveScroll: true });
        }
    };
</script>

<AppHead title="Peralatan Kantor" />

<div class="flex flex-col gap-6 p-4 sm:p-6">
    <section
        class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 p-6 text-white shadow-lg sm:p-8"
    >
        <div
            class="pointer-events-none absolute -right-12 -top-20 size-64 rounded-full bg-sky-400/15 blur-3xl"
        ></div>
        <div
            class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
        >
            <div class="flex flex-col gap-3">
                <div>
                    <h1
                        class="text-2xl font-semibold tracking-tight sm:text-3xl"
                    >
                        Peralatan Kantor
                    </h1>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-slate-300">
                        Katalog inventaris bersama yang dapat dilihat seluruh
                        pengguna.
                    </p>
                </div>
            </div>
            {#if canManage}
                <Link
                    href={create()}
                    class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-white px-4 text-sm font-semibold text-slate-950 shadow-sm transition hover:bg-indigo-50"
                >
                    <Plus class="size-4" />
                    Tambah peralatan
                </Link>
            {:else}
                <span
                    class="w-fit rounded-full border border-white/15 bg-white/5 px-3 py-1.5 text-xs font-medium text-slate-200"
                >
                    Akses lihat saja
                </span>
            {/if}
        </div>
    </section>

    <section class="grid gap-4 sm:grid-cols-2">
        <article
            class="rounded-2xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border"
        >
            <p class="text-sm text-muted-foreground">Jenis peralatan</p>
            <p class="mt-2 text-3xl font-semibold">{equipment.length}</p>
        </article>
        <article
            class="rounded-2xl border border-sidebar-border/70 bg-card p-5 shadow-sm dark:border-sidebar-border"
        >
            <p class="text-sm text-muted-foreground">Total unit</p>
            <p class="mt-2 text-3xl font-semibold">{totalQuantity}</p>
        </article>
    </section>

    <section class="flex flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <Search
                class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
            />
            <input
                value={query}
                oninput={(event) => (query = event.currentTarget.value)}
                aria-label="Cari peralatan"
                placeholder="Cari nama, kode, kategori, atau lokasi..."
                class="h-10 w-full rounded-md border border-input bg-background px-3 pl-9 text-sm shadow-xs outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
            />
        </div>
        <select
            bind:value={selectedCategory}
            aria-label="Filter kategori"
            class="h-10 rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50 sm:w-56"
        >
            {#each categories as category (category)}
                <option value={category}>{category}</option>
            {/each}
        </select>
    </section>

    {#if filteredEquipment.length > 0}
        <section
            class="overflow-hidden rounded-2xl border border-sidebar-border/70 bg-card shadow-sm dark:border-sidebar-border"
        >
            <div class="overflow-x-auto">
                <table class="w-full min-w-[980px] text-left text-sm">
                    <thead
                        class="border-b border-border bg-muted/50 text-xs font-semibold tracking-wide text-muted-foreground uppercase"
                    >
                        <tr>
                            <th scope="col" class="px-4 py-3">Kode</th>
                            <th scope="col" class="px-4 py-3">
                                Nama peralatan
                            </th>
                            <th scope="col" class="px-4 py-3">Kategori</th>
                            <th scope="col" class="px-4 py-3 text-right">
                                Jumlah
                            </th>
                            <th scope="col" class="px-4 py-3">Kondisi</th>
                            <th scope="col" class="px-4 py-3">Lokasi</th>
                            <th scope="col" class="px-4 py-3">Catatan</th>
                            {#if canManage}
                                <th scope="col" class="px-4 py-3 text-right">
                                    Aksi
                                </th>
                            {/if}
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border/70">
                        {#each filteredEquipment as item (item.id)}
                            <tr class="transition hover:bg-muted/30">
                                <td
                                    class="px-4 py-4 font-medium whitespace-nowrap"
                                >
                                    {item.code}
                                </td>
                                <td class="px-4 py-4 font-semibold">
                                    {item.name}
                                </td>
                                <td class="px-4 py-4 text-muted-foreground">
                                    {item.category}
                                </td>
                                <td class="px-4 py-4 text-right tabular-nums">
                                    {item.quantity}
                                    <span class="text-muted-foreground"
                                        >unit</span
                                    >
                                </td>
                                <td class="px-4 py-4">
                                    <span
                                        class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {conditionClass(
                                            item.condition,
                                        )}"
                                    >
                                        {conditionLabel(item.condition)}
                                    </span>
                                </td>
                                <td class="px-4 py-4 text-muted-foreground">
                                    <span
                                        class="inline-flex items-center gap-2 whitespace-nowrap"
                                    >
                                        <MapPin class="size-4 shrink-0" />
                                        {item.location}
                                    </span>
                                </td>
                                <td
                                    class="max-w-64 px-4 py-4 text-muted-foreground"
                                    title={item.notes ?? undefined}
                                >
                                    <span class="line-clamp-2">
                                        {item.notes || '—'}
                                    </span>
                                </td>
                                {#if canManage}
                                    <td class="px-4 py-4">
                                        <div
                                            class="flex justify-end gap-2 whitespace-nowrap"
                                        >
                                            <Link
                                                href={edit({
                                                    equipment: item.id,
                                                })}
                                                class="inline-flex h-8 items-center gap-1.5 rounded-lg border border-border px-2.5 text-xs font-medium transition hover:bg-muted"
                                            >
                                                <Pencil class="size-3.5" />
                                                Ubah
                                            </Link>
                                            <button
                                                type="button"
                                                onclick={() =>
                                                    removeEquipment(item)}
                                                class="inline-flex h-8 items-center gap-1.5 rounded-lg px-2.5 text-xs font-medium text-destructive transition hover:bg-destructive/10"
                                            >
                                                <Trash2 class="size-3.5" />
                                                Hapus
                                            </button>
                                        </div>
                                    </td>
                                {/if}
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
        </section>
    {:else}
        <section
            class="flex min-h-64 flex-col items-center justify-center gap-3 rounded-2xl border border-dashed border-border bg-card/60 p-8 text-center"
        >
            <div
                class="flex size-12 items-center justify-center rounded-2xl bg-muted text-muted-foreground"
            >
                <Package class="size-6" />
            </div>
            <div>
                <h2 class="font-semibold">
                    {equipment.length === 0
                        ? 'Katalog masih kosong'
                        : 'Peralatan tidak ditemukan'}
                </h2>
                <p class="mt-1 max-w-md text-sm text-muted-foreground">
                    {equipment.length === 0
                        ? 'Tambahkan peralatan kantor pertama agar dapat dilihat seluruh pengguna.'
                        : 'Coba ubah kata pencarian atau pilih kategori lain.'}
                </p>
            </div>
            {#if canManage && equipment.length === 0}
                <Link
                    href={create()}
                    class="inline-flex h-9 items-center gap-2 rounded-xl bg-primary px-4 text-sm font-medium text-primary-foreground transition hover:bg-primary/90"
                >
                    <Plus class="size-4" />
                    Tambah peralatan
                </Link>
            {/if}
        </section>
    {/if}
</div>
