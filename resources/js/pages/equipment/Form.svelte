<script module lang="ts">
    import { dashboard } from '@/routes';
    import { index as equipmentIndexRoute } from '@/routes/equipment';
    import type {
        EquipmentItem as EquipmentLayoutProps,
        Team as TeamLayoutProps,
    } from '@/types';

    export const layout = (props: {
        currentTeam: TeamLayoutProps;
        equipment: EquipmentLayoutProps | null;
    }) => ({
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(props.currentTeam.slug),
            },
            {
                title: 'Peralatan Kantor',
                href: equipmentIndexRoute(),
            },
            {
                title: props.equipment ? 'Ubah Peralatan' : 'Tambah Peralatan',
                href: '#',
            },
        ],
    });
</script>

<script lang="ts">
    import { Form, Link } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import { Button } from '@/components/ui/button';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    import { index as equipmentIndex, store, update } from '@/routes/equipment';
    import type { EquipmentItem } from '@/types';

    let { equipment }: { equipment: EquipmentItem | null } = $props();
    const formRoute = $derived(
        equipment ? update.form(equipment.id) : store.form(),
    );
    const title = $derived(equipment ? 'Ubah peralatan' : 'Tambah peralatan');
</script>

<AppHead {title} />

<div class="mx-auto flex w-full max-w-3xl flex-col gap-6 p-4 sm:p-6">
    <section
        class="rounded-3xl bg-gradient-to-br from-slate-950 via-slate-900 to-indigo-950 p-6 text-white shadow-lg sm:p-8"
    >
        <h1 class="mt-2 text-2xl font-semibold tracking-tight">{title}</h1>
        <p class="mt-2 text-sm leading-6 text-slate-300">
            Lengkapi informasi inventaris agar seluruh pengguna dapat melihat
            data yang sama.
        </p>
    </section>

    <Form
        {...formRoute}
        class="grid gap-5 rounded-2xl border bg-card p-5 sm:p-7"
    >
        {#snippet children({ errors, processing })}
            <div class="grid gap-5 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="code">Kode inventaris</Label>
                    <Input
                        id="code"
                        name="code"
                        value={equipment?.code ?? ''}
                        placeholder="Contoh: INV-001"
                        maxlength="64"
                        required
                    />
                    <InputError message={errors.code} />
                </div>
                <div class="grid gap-2">
                    <Label for="name">Nama peralatan</Label>
                    <Input
                        id="name"
                        name="name"
                        value={equipment?.name ?? ''}
                        placeholder="Contoh: Laptop kantor"
                        maxlength="191"
                        required
                    />
                    <InputError message={errors.name} />
                </div>
                <div class="grid gap-2">
                    <Label for="category">Kategori</Label>
                    <Input
                        id="category"
                        name="category"
                        value={equipment?.category ?? ''}
                        placeholder="Contoh: Elektronik"
                        maxlength="100"
                        required
                    />
                    <InputError message={errors.category} />
                </div>
                <div class="grid gap-2">
                    <Label for="quantity">Jumlah unit</Label>
                    <Input
                        id="quantity"
                        name="quantity"
                        type="number"
                        min="0"
                        max="1000000"
                        value={equipment?.quantity ?? 0}
                        required
                    />
                    <InputError message={errors.quantity} />
                </div>
                <div class="grid gap-2">
                    <Label for="condition">Kondisi</Label>
                    <select
                        id="condition"
                        name="condition"
                        value={equipment?.condition ?? 'baik'}
                        class="h-10 rounded-md border border-input bg-background px-3 text-sm shadow-xs outline-none focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
                    >
                        <option value="baik">Baik</option>
                        <option value="perlu_perbaikan">Perlu perbaikan</option>
                        <option value="rusak">Rusak</option>
                    </select>
                    <InputError message={errors.condition} />
                </div>
                <div class="grid gap-2">
                    <Label for="location">Lokasi</Label>
                    <Input
                        id="location"
                        name="location"
                        value={equipment?.location ?? ''}
                        placeholder="Contoh: Ruang administrasi"
                        maxlength="191"
                        required
                    />
                    <InputError message={errors.location} />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="notes">Catatan (opsional)</Label>
                <textarea
                    id="notes"
                    name="notes"
                    rows="4"
                    maxlength="2000"
                    class="resize-y rounded-md border border-input bg-background px-3 py-2 text-sm shadow-xs outline-none placeholder:text-muted-foreground focus-visible:border-ring focus-visible:ring-3 focus-visible:ring-ring/50"
                    placeholder="Tambahkan keterangan lain bila diperlukan"
                    >{equipment?.notes ?? ''}</textarea
                >
                <InputError message={errors.notes} />
            </div>

            <div
                class="flex flex-col-reverse gap-3 border-t border-border/70 pt-5 sm:flex-row sm:justify-end"
            >
                <Button type="button" variant="outline" asChild>
                    {#snippet children(props)}
                        <Link {...props} href={equipmentIndex()}>Batal</Link>
                    {/snippet}
                </Button>
                <Button type="submit" disabled={processing}>
                    {processing ? 'Menyimpan...' : 'Simpan peralatan'}
                </Button>
            </div>
        {/snippet}
    </Form>
</div>
